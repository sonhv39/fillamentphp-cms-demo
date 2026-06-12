<?php

namespace App\Filesystem;

use League\Flysystem\Filesystem;
use Throwable;

class SafeExistenceFilesystem extends Filesystem
{
    public function has(string $location): bool
    {
        try {
            return parent::has($location);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function fileExists(string $location): bool
    {
        try {
            return parent::fileExists($location);
        } catch (Throwable $e) {
            return false;
        }
    }

    public function directoryExists(string $location): bool
    {
        try {
            return parent::directoryExists($location);
        } catch (Throwable $e) {
            return false;
        }
    }
}
