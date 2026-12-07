<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    private function binary(string $env, string $fallback): string
    {
        $configured = env($env);
        if ($configured && is_file($configured)) return $configured;

        $candidates = PHP_OS_FAMILY === 'Windows'
            ? ['C:\\xampp\\mysql\\bin\\'.$fallback.'.exe', 'C:\\laragon\\bin\\mysql\\'.$fallback.'.exe']
            : ['/usr/bin/'.$fallback, '/usr/local/bin/'.$fallback];

        foreach ($candidates as $candidate) if (is_file($candidate)) return $candidate;
        return $fallback;
    }

    private function connection(): array
    {
        $config = config('database.connections.'.config('database.default'));
        if (($config['driver'] ?? null) !== 'mysql') {
            throw new RuntimeException('Backup dan restore saat ini hanya mendukung MySQL/MariaDB.');
        }
        return $config;
    }

    private function command(string $binary, array $db): array
    {
        return [$binary, '--host='.($db['host'] ?? '127.0.0.1'), '--port='.(string)($db['port'] ?? 3306),
            '--user='.($db['username'] ?? ''), '--default-character-set=utf8mb4'];
    }

    public function create(): string
    {
        $db = $this->connection();
        $filename = 'kasierin-'.now()->format('Ymd-His').'-'.str()->random(6).'.sql';
        $path = 'backups/'.$filename;
        Storage::disk('local')->makeDirectory('backups');
        $absolute = Storage::disk('local')->path($path);
        $handle = fopen($absolute, 'wb');
        if (!$handle) throw new RuntimeException('Tidak dapat membuat file backup.');

        try {
            fwrite($handle, "-- KASIERIN_DATABASE_BACKUP v1\n-- Generated: ".now()->toIso8601String()."\n");
            $process = new Process([...$this->command(env('DB_DUMP_PATH', '') ?: $this->binary('DB_DUMP_PATH', 'mysqldump'), $db),
                '--single-transaction', '--routines', '--triggers', '--hex-blob', $db['database']]);
            $process->setEnv(['MYSQL_PWD' => $db['password'] ?? '']);
            $process->setTimeout(1800);
            $process->run(function ($type, $buffer) use ($handle) {
                if ($type === Process::OUT || $type === Process::ERR) fwrite($handle, $buffer);
            });
            if (!$process->isSuccessful()) throw new RuntimeException('Backup gagal. Periksa MySQL dan ketersediaan mysqldump.');
        } catch (\Throwable $e) {
            fclose($handle);
            @unlink($absolute);
            throw $e;
        }
        fclose($handle);
        return $path;
    }

    public function restore(string $absolutePath): void
    {
        $db = $this->connection();
        $handle = fopen($absolutePath, 'rb');
        if (!$handle) throw new RuntimeException('File backup tidak dapat dibaca.');
        try {
            $process = new Process([...$this->command($this->binary('DB_CLIENT_PATH', 'mysql'), $db), $db['database']]);
            $process->setEnv(['MYSQL_PWD' => $db['password'] ?? '']);
            $process->setInput($handle);
            $process->setTimeout(1800);
            $process->run();
            if (!$process->isSuccessful()) throw new RuntimeException('Restore gagal. Database tidak dapat dipulihkan dari file tersebut.');
        } finally {
            fclose($handle);
        }
    }
}
