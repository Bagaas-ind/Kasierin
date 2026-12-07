<?php

namespace App\Http\Controllers;

use App\Services\DatabaseBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class DatabaseBackupController extends Controller
{
    public function index()
    {
        $files = collect(Storage::disk('local')->files('backups'))
            ->filter(fn ($path) => str_ends_with($path, '.sql'))
            ->map(fn ($path) => ['name' => basename($path), 'size' => Storage::disk('local')->size($path), 'date' => Storage::disk('local')->lastModified($path)])
            ->sortByDesc('date')->values();

        return view('backups.index', compact('files'));
    }

    public function create(DatabaseBackupService $service)
    {
        try {
            $path = $service->create();
            return back()->with('success', 'Backup berhasil dibuat: '.basename($path));
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Backup gagal dibuat. Periksa konfigurasi server.');
        }
    }

    public function download(string $filename)
    {
        abort_unless(preg_match('/^kasierin-[0-9]{8}-[0-9]{6}-[a-zA-Z0-9]{6}\.sql$/', $filename), 404);
        $path = 'backups/'.$filename;
        abort_unless(Storage::disk('local')->exists($path), 404);
        return Storage::disk('local')->download($path, $filename, ['Content-Type' => 'application/sql']);
    }

    public function destroy(string $filename)
    {
        abort_unless(preg_match('/^kasierin-[0-9]{8}-[0-9]{6}-[a-zA-Z0-9]{6}\.sql$/', $filename), 404);
        Storage::disk('local')->delete('backups/'.$filename);
        return back()->with('success', 'File backup dihapus.');
    }

    public function restore(Request $request, DatabaseBackupService $service)
    {
        $request->validate([
            'backup_file' => ['required', 'file', 'max:51200', 'mimes:sql,txt'],
            'confirmation' => ['required', 'in:RESTORE'],
        ]);

        $file = $request->file('backup_file');
        $prefix = file_get_contents($file->getRealPath(), false, null, 0, 80);
        if (!str_starts_with((string) $prefix, '-- KASIERIN_DATABASE_BACKUP v1')) {
            throw ValidationException::withMessages(['backup_file' => 'File bukan backup SQL Kasierin yang valid.']);
        }

        try {
            $service->restore($file->getRealPath());
            return back()->with('success', 'Restore database selesai. Silakan periksa data sebelum melanjutkan operasional.');
        } catch (Throwable $e) {
            report($e);
            return back()->with('error', $e instanceof RuntimeException ? $e->getMessage() : 'Restore gagal. Periksa file dan konfigurasi database.');
        }
    }
}
