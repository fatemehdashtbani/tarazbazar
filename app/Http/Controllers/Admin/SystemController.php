<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\BackupService;
use App\Support\PersianDigits;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Throwable;

class SystemController extends Controller
{
    /**
     * Show database status, product image storage, backups and quick tools.
     */
    public function index(BackupService $backups): View
    {
        $connection = (string) config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver", $connection);
        $connected = false;

        try {
            DB::connection()->getPdo();
            DB::connection()->select('select 1');
            $connected = true;
        } catch (Throwable) {
            $connected = false;
        }

        $storagePath = storage_path('app/public');
        $files = 0;
        $bytes = 0;

        if (is_dir($storagePath)) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($storagePath, RecursiveDirectoryIterator::SKIP_DOTS),
            );

            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $files++;
                $bytes += (int) $file->getSize();
            }
        }

        return view('admin.system.index', [
            'version' => (string) config('app.version', '2.1.0'),
            'database' => [
                'connected' => $connected,
                'driver' => $driver,
                'label' => match ($driver) {
                    'pgsql' => 'PostgreSQL',
                    'mysql', 'mariadb' => 'MySQL',
                    'sqlite' => 'SQLite',
                    'sqlsrv' => 'SQL Server',
                    default => strtoupper($driver),
                },
                'name' => (string) config("database.connections.{$connection}.database", ''),
            ],
            'storage' => [
                'files' => $files,
                'bytes' => $bytes,
                'human' => $this->formatBytes($bytes),
            ],
            'backups' => $backups->backups(),
        ]);
    }

    /**
     * Clear the application cache and compiled views.
     */
    public function clearCache(Request $request, AuditLogger $audit): RedirectResponse
    {
        try {
            Artisan::call('optimize:clear');
        } catch (Throwable $exception) {
            return redirect()
                ->route('admin.system.index')
                ->withErrors(['system' => 'پاک‌سازی کش انجام نشد: '.$exception->getMessage()]);
        }

        $audit->record(null, $request->user(), 'system.cache_cleared');

        return redirect()
            ->route('admin.system.index')
            ->with('status', 'کش برنامه پاک شد.');
    }

    /**
     * Create a backup archive and report the file name.
     */
    public function backup(Request $request, BackupService $backups, AuditLogger $audit): RedirectResponse
    {
        try {
            $filename = $backups->run();
        } catch (Throwable $exception) {
            return redirect()
                ->route('admin.system.index')
                ->withErrors(['system' => 'اجرای بکاپ انجام نشد: '.$exception->getMessage()]);
        }

        $audit->record(null, $request->user(), 'system.backup_run', null, [
            'filename' => $filename,
        ]);

        return redirect()
            ->route('admin.system.index')
            ->with('status', 'بکاپ ساخته شد: '.$filename);
    }

    /**
     * Format a byte count into a short Persian size.
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '۰ بایت';
        }

        $units = ['بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت'];
        $power = (int) min(count($units) - 1, floor(log($bytes, 1024)));
        $value = $bytes / (1024 ** $power);
        $formatted = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return PersianDigits::of($formatted).' '.$units[$power];
    }
}
