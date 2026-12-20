<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use Throwable;
use ZipArchive;

class BackupService
{
    /**
     * Create a zip backup of product images and the database.
     */
    public function run(): string
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        $filename = 'backup-'.now()->format('Y-m-d-His').'.zip';
        $path = $directory.DIRECTORY_SEPARATOR.$filename;

        $zip = new ZipArchive;

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('ساخت فایل بکاپ ممکن نشد.');
        }

        $this->addDirectory($zip, storage_path('app/public'), 'storage/app/public');
        $this->addDatabaseDump($zip);

        $zip->close();

        return $filename;
    }

    /**
     * List the latest backup files.
     *
     * @return array<int, array{name: string, bytes: int, created_at: int}>
     */
    public function backups(): array
    {
        $directory = storage_path('app/backups');

        if (! is_dir($directory)) {
            return [];
        }

        $files = [];

        foreach (glob($directory.DIRECTORY_SEPARATOR.'*.zip') ?: [] as $file) {
            $files[] = [
                'name' => basename($file),
                'bytes' => (int) filesize($file),
                'created_at' => (int) filemtime($file),
            ];
        }

        usort($files, fn (array $a, array $b): int => $b['created_at'] <=> $a['created_at']);

        return $files;
    }

    /**
     * Add every file of a directory to the archive.
     */
    private function addDirectory(ZipArchive $zip, string $directory, string $prefix): void
    {
        if (! is_dir($directory)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($directory) + 1));
            $zip->addFile($file->getPathname(), $prefix.'/'.$relative);
        }
    }

    /**
     * Add a database dump when the driver supports it.
     */
    private function addDatabaseDump(ZipArchive $zip): void
    {
        $connection = (string) config('database.default');
        $config = (array) config("database.connections.{$connection}", []);
        $driver = (string) ($config['driver'] ?? $connection);

        if ($driver === 'sqlite') {
            $database = (string) ($config['database'] ?? '');

            if ($database !== '' && is_file($database)) {
                $zip->addFile($database, 'database/'.basename($database));
            }

            return;
        }

        if ($driver === 'pgsql') {
            try {
                $result = Process::env(['PGPASSWORD' => (string) ($config['password'] ?? '')])
                    ->timeout(30)
                    ->run([
                        'pg_dump',
                        '-h', (string) ($config['host'] ?? '127.0.0.1'),
                        '-p', (string) ($config['port'] ?? '5432'),
                        '-U', (string) ($config['username'] ?? ''),
                        '-d', (string) ($config['database'] ?? ''),
                        '--no-owner',
                        '--no-privileges',
                    ]);

                if ($result->successful() && $result->output() !== '') {
                    $zip->addFromString('database.sql', $result->output());

                    return;
                }
            } catch (Throwable) {
                // Fall through to the info file when pg_dump is not available.
            }
        }

        $zip->addFromString(
            'database-info.txt',
            'Database driver: '.$driver.PHP_EOL.'Created at: '.now()->toDateTimeString().PHP_EOL,
        );
    }
}
