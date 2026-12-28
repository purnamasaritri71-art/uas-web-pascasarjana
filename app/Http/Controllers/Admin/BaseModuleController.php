<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminModules;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class BaseModuleController extends Controller
{
    protected function indexView(string $key, Request $request, ?Model $item = null): View
    {
        $meta = AdminModules::get($key);
        $term = $request->string('q')->toString();

        $query = $meta['model']::query();

        if ($term !== '') {
            $query->search($term, $meta['search']);
        }

        [$column, $direction] = $meta['order'];
        $items = $query->orderBy($column, $direction)->paginate(10)->withQueryString();

        return view('admin.kelola-data', [
            'items' => $items,
            'meta' => $meta,
            'modul' => $key,
            'item' => $item,
            'search' => $term,
        ]);
    }

    protected function redirectSuccess(string $key, string $message): RedirectResponse
    {
        return redirect()->route(AdminModules::get($key)['resource'].'.index')
            ->with('status', $message);
    }

    protected function syncMedia(?UploadedFile $file, ?string $currentPath, string $directory): ?string
    {
        if ($file === null) {
            return $currentPath;
        }

        $supabaseUrl = rtrim((string) env('SUPABASE_URL', config('services.supabase.url', '')), '/');
        $serviceKey = (string) env('SUPABASE_SERVICE_ROLE_KEY', config('services.supabase.service_key', ''));
        $bucket = trim((string) env('SUPABASE_BUCKET', config('services.supabase.bucket', 'portal')), '/');

        $extension = $file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg';
        $objectPath = trim($directory, '/').'/'.Str::uuid().'.'.strtolower($extension);

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$serviceKey,
                    'apikey' => $serviceKey,
                    'Content-Type' => $file->getMimeType() ?: 'application/octet-stream',
                    'x-upsert' => 'true',
                ])->withBody((string) file_get_contents($file->getRealPath()), $file->getMimeType() ?: 'application/octet-stream')
                    ->put($supabaseUrl.'/storage/v1/object/'.$bucket.'/'.$objectPath);

                if ($response->successful()) {
                    if ($currentPath !== null && $currentPath !== '' && $currentPath !== $objectPath) {
                        $this->deleteMedia($currentPath);
                    }

                    return $objectPath;
                }

                Log::warning('Upload Supabase gagal', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'path' => $objectPath,
                ]);

                return $currentPath;
            } catch (\Throwable $e) {
                Log::warning('Upload Supabase error: '.$e->getMessage(), ['path' => $objectPath]);

                return $currentPath;
            }
        }

        try {
            $storedPath = Storage::disk(config('filesystems.default'))
                ->putFile($directory, $file, 'public') ?: null;

            if ($storedPath !== null && $currentPath !== null && $currentPath !== '' && $currentPath !== $storedPath) {
                $this->deleteMedia($currentPath);
            }

            return $storedPath ?: $currentPath;
        } catch (\Throwable $e) {
            Log::warning('Upload media gagal: '.$e->getMessage(), ['directory' => $directory]);

            return $currentPath;
        }
    }

    protected function deleteMedia(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $supabaseUrl = rtrim((string) env('SUPABASE_URL', config('services.supabase.url', '')), '/');
        $serviceKey = (string) env('SUPABASE_SERVICE_ROLE_KEY', config('services.supabase.service_key', ''));
        $bucket = trim((string) env('SUPABASE_BUCKET', config('services.supabase.bucket', 'portal')), '/');
        $cleanPath = ltrim($path, '/');

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            try {
                Http::withHeaders([
                    'Authorization' => 'Bearer '.$serviceKey,
                    'apikey' => $serviceKey,
                ])->delete($supabaseUrl.'/storage/v1/object/'.$bucket.'/'.$cleanPath);

                return;
            } catch (\Throwable $e) {
                Log::warning('Hapus media Supabase gagal: '.$e->getMessage(), ['path' => $cleanPath]);
            }
        }

        $disk = Storage::disk(config('filesystems.default'));

        try {
            if ($disk->exists($cleanPath)) {
                $disk->delete($cleanPath);
            }
        } catch (\Throwable $e) {
            Log::warning('Hapus media gagal: '.$e->getMessage(), ['path' => $cleanPath]);
        }
    }
}
