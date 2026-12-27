<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminModules;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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

        if ($currentPath !== null && $currentPath !== '') {
            $this->deleteMedia($currentPath);
        }

        try {
            return Storage::disk(config('filesystems.default'))
                ->putFile($directory, $file, 'public') ?: null;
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

        $disk = Storage::disk(config('filesystems.default'));

        try {
            if ($disk->exists($path)) {
                $disk->delete($path);
            }
        } catch (\Throwable $e) {
            Log::warning('Hapus media gagal: '.$e->getMessage(), ['path' => $path]);
        }
    }
}
