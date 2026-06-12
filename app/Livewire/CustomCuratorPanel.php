<?php

namespace App\Livewire;

use Awcodes\Curator\Components\Modals\CuratorPanel;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;
use Awcodes\Curator\Models\Media;
use Illuminate\Support\Arr;
use Livewire\Attributes\On;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Log;

class CustomCuratorPanel extends CuratorPanel
{
    public string $layout = 'grid'; // 'grid' or 'list'
    public string $selectedDirectory = 'all';


    protected function createMediaFiles(array $formData): array
    {
        Log::info('[DEBUG-MEDIA] createMediaFiles triggered.', [
            'formDataKeys' => array_keys($formData),
            'files_count' => isset($formData['files_to_add']) ? count($formData['files_to_add']) : 0,
        ]);

        try {
            $media = parent::createMediaFiles($formData);

            Log::info('[DEBUG-MEDIA] createMediaFiles successfully completed.', [
                'created_count' => count($media),
                'created_ids' => collect($media)->pluck('id')->toArray(),
            ]);

            return $media;
        } catch (\Throwable $e) {
            Log::error('[DEBUG-MEDIA] Exception in createMediaFiles!', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    #[On('open-modal')]
    public function openModal(string $id, array $settings = []): void
    {
        if ($id === 'curator-panel') {
            if (isset($settings['selected'])) {
                $settings['selected'] = collect($settings['selected'])
                    ->filter(function ($item) {
                        return ! is_null($item) && $item !== false;
                    })
                    ->toArray();
            }
        }
        parent::openModal($id, $settings);
    }


    public function getFiles(int $page = 0, bool $excludeSelected = false): array
    {
        if (! $this->mediaClass) {
            $this->mediaClass = App::make(Media::class);
        }

        $files = $this->mediaClass->query()
            ->when(filament()->hasTenancy() && $this->isTenantAware, function ($query) {
                return $query->where($this->tenantOwnershipRelationshipName . '_id', filament()->getTenant()->id);
            })
            ->when($this->selected, function ($query, $selected) {
                $selected = collect($selected)->pluck('id')->toArray();

                return $query->whereNotIn('id', $selected);
            })
            ->when($this->selectedDirectory !== 'all', function ($query) {
                return $query->where('directory', $this->selectedDirectory);
            })
            ->when($this->isLimitedToDirectory && $this->selectedDirectory === 'all', function ($query) {
                return $query->where('directory', $this->directory);
            })
            ->when($this->types, function ($query) {
                return $query->where(function ($query) {
                    $types = $this->types;
                    $query = $query->whereIn('type', $types);
                    $wildcardTypes = collect($types)->filter(fn ($type) => str_contains($type, '*'));
                    $wildcardTypes?->map(fn ($type) => $query->orWhere('type', 'LIKE', str_replace('*', '%', $type)));
                });
            })
            ->orderBy('created_at', $this->defaultSort);

        $paginator = $files->paginate($this->defaultLimit, page: $page);

        $this->currentPage = $paginator->currentPage();
        $this->mediaCount = $paginator->total();
        $this->lastPage = $paginator->lastPage();

        $items = $paginator->items();

        if (! $excludeSelected && $this->selected) {
            $selected = collect($this->selected)->pluck('id')->toArray();

            $selectedItems = $this->mediaClass
                ->query()
                ->whereIn('id', $selected)
                ->get()
                ->sortBy(function ($model) use ($selected) {
                    return array_search($model->id, $selected);
                });

            array_unshift($items, ...$selectedItems);

            $this->setMediaForm();
            $this->context = count($this->selected) === 1 ? 'edit' : 'create';
        }

        return collect($items)->map(function ($item) {
            return $item->toArray();
        })->toArray();
    }

    public function updatedSearch(): void
    {
        if (! $this->mediaClass) {
            $this->mediaClass = App::make(Media::class);
        }

        $this->files = $this->mediaClass
            ->query()
            ->when($this->selectedDirectory !== 'all', function ($query) {
                return $query->where('directory', $this->selectedDirectory);
            })
            ->when($this->isLimitedToDirectory && $this->selectedDirectory === 'all', function ($query) {
                return $query->where('directory', $this->directory);
            })
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('title', 'like', '%' . $this->search . '%')
                    ->orWhere('alt', 'like', '%' . $this->search . '%')
                    ->orWhere('caption', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->limit(50)
            ->get()
            ->toArray();
    }

    public function updatedSelectedDirectory(): void
    {
        $this->files = $this->getFiles();
    }

    public function toggleLayout(): void
    {
        $this->layout = $this->layout === 'grid' ? 'list' : 'grid';
    }

    public function getDirectories(): array
    {
        if (! $this->mediaClass) {
            $this->mediaClass = App::make(Media::class);
        }

        return $this->mediaClass->query()
            ->when(filament()->hasTenancy() && $this->isTenantAware, function ($query) {
                return $query->where($this->tenantOwnershipRelationshipName . '_id', filament()->getTenant()->id);
            })
            ->select('directory')
            ->distinct()
            ->pluck('directory')
            ->filter()
            ->toArray();
    }

    public function addToSelection(int | string $id): void
    {
        if (! $this->mediaClass) {
            $this->mediaClass = App::make(Media::class);
        }

        $item = collect($this->files)->firstWhere('id', $id);

        if (! $item) {
            $media = $this->mediaClass->find($id);
            if ($media) {
                $item = $media->toArray();
            }
        }

        if (! $item) {
            return;
        }

        if ($this->isMultiple) {
            $this->selected[] = $item;
        } else {
            $this->selected = [$item];
        }

        $this->context = count($this->selected) === 1 ? 'edit' : 'create';
        $this->setMediaForm();
    }

    public function removeFromSelection(int | string $id): void
    {
        $this->selected = collect($this->selected)
            ->filter()
            ->reject(function ($selectedItem) use ($id) {
                return isset($selectedItem['id']) && $selectedItem['id'] === $id;
            })
            ->toArray();

        $this->context = count($this->selected) === 1 ? 'edit' : 'create';
        $this->setMediaForm();
    }

    public function setMediaForm(): void
    {
        if (! $this->mediaClass) {
            $this->mediaClass = App::make(Media::class);
        }

        if (count($this->selected) === 1) {
            $first = Arr::first($this->selected);
            if ($first && isset($first['id'])) {
                $item = $this->mediaClass->find($first['id']);
                if ($item) {
                    $this->form->fill($item->toArray());
                    return;
                }
            }
        }
        $this->form->fill();
    }

    public function render(): View
    {
        return view('custom-curator-panel');
    }
}

