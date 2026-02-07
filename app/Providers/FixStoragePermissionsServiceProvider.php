<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * Works around "Permission denied" on storage/logs and "readonly database" for sessions
 * when storage or database directories are not writable (e.g. on Windows).
 */
class FixStoragePermissionsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Force stderr for logging when storage/logs is not writable
        $logPath = storage_path('logs');
        $logsWritable = is_dir($logPath) && is_writable($logPath);
        if (!$logsWritable) {
            config(['logging.default' => 'stderr']);
        } else {
            $testFile = $logPath . '/.write_test_' . getmypid();
            if (@file_put_contents($testFile, '') === false) {
                config(['logging.default' => 'stderr']);
            } else {
                @unlink($testFile);
            }
        }

        // Force file session driver to avoid "readonly database" (SQLite/dir permission issues)
        $driver = config('session.driver');
        if ($driver === 'database') {
            $dbPath = config('database.connections.sqlite.database');
            if ($dbPath && is_string($dbPath)) {
                $dbDir = dirname($dbPath);
                if ((file_exists($dbPath) && !is_writable($dbPath)) || (is_dir($dbDir) && !is_writable($dbDir))) {
                    config(['session.driver' => 'file']);
                }
            }
        }
    }

    public function boot(): void
    {
        //
    }
}
