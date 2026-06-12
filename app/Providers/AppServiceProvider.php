<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Aws\S3\S3Client;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter as S3Adapter;
use League\Flysystem\AwsS3V3\PortableVisibilityConverter as AwsS3PortableVisibilityConverter;
use League\Flysystem\Visibility;
use Illuminate\Filesystem\AwsS3V3Adapter;
use App\Filesystem\SafeExistenceFilesystem;
use Illuminate\Support\Arr;
use Livewire\Livewire;
use App\Livewire\CustomCuratorPanel;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Log all Livewire upload requests
        if (request()->is('livewire/upload-file*')) {
            \Illuminate\Support\Facades\Log::info('[DEBUG-MEDIA] Livewire upload request received.', [
                'url' => request()->fullUrl(),
                'method' => request()->method(),
                'files' => collect(request()->allFiles())->map(fn($f) => [
                    'name' => is_array($f) ? count($f) : $f->getClientOriginalName(),
                    'mime' => is_array($f) ? null : $f->getMimeType(),
                    'size' => is_array($f) ? null : $f->getSize(),
                ])->toArray(),
                'all' => request()->all(),
            ]);
        }

        // Log all Livewire component update requests related to curator / media
        if (request()->is('livewire/update*')) {
            $components = request()->input('components', []);
            foreach ($components as $component) {
                if (isset($component['snapshot'])) {
                    $snapshot = json_decode($component['snapshot'], true);
                    $componentName = $snapshot['memo']['name'] ?? '';
                    \Illuminate\Support\Facades\Log::info('[DEBUG-MEDIA] Livewire component update request.', [
                        'component' => $componentName,
                        'updates' => $component['updates'] ?? [],
                        'calls' => $component['calls'] ?? [],
                    ]);
                }
            }
        }

        Livewire::component('curator-panel', CustomCuratorPanel::class);

        Storage::extend('s3', function ($app, $config) {

            $config += ['version' => 'latest'];

            if (! empty($config['key']) && ! empty($config['secret'])) {
                $config['credentials'] = Arr::only($config, ['key', 'secret']);

                if (! empty($config['token'])) {
                    $config['credentials']['token'] = $config['token'];
                }
            }

            $s3Config = Arr::except($config, ['token']);

            $root = (string) ($s3Config['root'] ?? '');

            $visibility = new AwsS3PortableVisibilityConverter(
                $config['visibility'] ?? Visibility::PUBLIC
            );

            $streamReads = $s3Config['stream_reads'] ?? false;

            $client = new S3Client($s3Config);

            $s3Adapter = new S3Adapter($client, $s3Config['bucket'], $root, $visibility, null, $config['options'] ?? [], $streamReads);

            $adapter = $s3Adapter;

            if ($config['read-only'] ?? false === true) {
                $adapter = new \League\Flysystem\ReadOnly\ReadOnlyFilesystemAdapter($adapter);
            }

            if (! empty($config['prefix'])) {
                $adapter = new \League\Flysystem\PathPrefixing\PathPrefixedAdapter($adapter, $config['prefix']);
            }

            if (str_contains($config['endpoint'] ?? '', 'r2.cloudflarestorage.com')) {
                $config['retain_visibility'] = false;
            }

            $flysystem = new SafeExistenceFilesystem($adapter, Arr::only($config, [
                'directory_visibility',
                'disable_asserts',
                'retain_visibility',
                'temporary_url',
                'url',
                'visibility',
            ]));

            return new AwsS3V3Adapter(
                $flysystem, $s3Adapter, $s3Config, $client
            );
        });
    }
}

