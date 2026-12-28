<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $table = $this->resolveNewsTable();
        $items = collect();
        $search = (string) $request->query('q', '');
        $modul = 'berita';
        $item = null;

        if ($table) {
            $query = DB::table($table);

            if ($search !== '') {
                $query->where(function ($q) use ($table, $search) {
                    foreach (['title', 'excerpt', 'body', 'slug'] as $col) {
                        if (Schema::hasColumn($table, $col)) {
                            $q->orWhere($col, 'like', '%' . $search . '%');
                        }
                    }
                });
            }

            if (Schema::hasColumn($table, 'published_at')) {
                $query->orderByDesc('published_at');
            } elseif (Schema::hasColumn($table, 'created_at')) {
                $query->orderByDesc('created_at');
            } else {
                $query->orderByDesc('id');
            }

            $items = $query->paginate(15)->withQueryString();
        }

        $meta = $this->buildMeta('index');

        $view = $this->resolveView([
            'admin.news.index',
            'admin.berita.index',
            'admin.kelola-data',
        ]);

        if ($view) {
            return view($view, compact('items', 'meta', 'search', 'modul', 'item'));
        }

        return response()->json([
            'status' => 'ok',
            'table' => $table,
            'count' => is_object($items) && method_exists($items, 'total') ? $items->total() : 0,
        ]);
    }

    public function create()
    {
        $meta = $this->buildMeta('create');
        $search = '';
        $modul = 'berita';
        $item = null;

        $view = $this->resolveView([
            'admin.news.create',
            'admin.berita.create',
            'admin.kelola-data',
        ]);

        abort_unless($view, 404);

        return view($view, compact('meta', 'search', 'modul', 'item'));
    }

    public function store(Request $request)
    {
        $table = $this->resolveNewsTable();
        abort_unless($table, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [];
        foreach (['title', 'excerpt', 'body', 'published_at'] as $col) {
            if (array_key_exists($col, $data) && Schema::hasColumn($table, $col)) {
                $payload[$col] = $data[$col];
            }
        }

        $fallbackText = Str::limit(strip_tags((string) ($data['body'] ?? $data['title'])), 160);

        if (Schema::hasColumn($table, 'excerpt') && empty($payload['excerpt'])) {
            $payload['excerpt'] = $fallbackText;
        }
        if (Schema::hasColumn($table, 'summary') && empty($payload['summary'])) {
            $payload['summary'] = $fallbackText;
        }
        if (Schema::hasColumn($table, 'content') && empty($payload['content'])) {
            $payload['content'] = (string) $data['body'];
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnailUrl = $this->storeThumbnail($request);

            if (Schema::hasColumn($table, 'thumbnail')) {
                $payload['thumbnail'] = $thumbnailUrl;
            }
            if (Schema::hasColumn($table, 'image') && empty($payload['image'])) {
                $payload['image'] = $thumbnailUrl;
            }
        }

        if (Schema::hasColumn($table, 'slug') && empty($payload['slug'])) {
            $payload['slug'] = Str::slug($data['title']) . '-' . time();
        }

        if (Schema::hasColumn($table, 'status') && empty($payload['status'])) {
            $payload['status'] = 'published';
        }
        if (Schema::hasColumn($table, 'is_published') && ! array_key_exists('is_published', $payload)) {
            $payload['is_published'] = true;
        }
        if (Schema::hasColumn($table, 'published') && ! array_key_exists('published', $payload)) {
            $payload['published'] = true;
        }
        if (Schema::hasColumn($table, 'is_active') && ! array_key_exists('is_active', $payload)) {
            $payload['is_active'] = true;
        }
        if (Schema::hasColumn($table, 'author') && empty($payload['author'])) {
            $payload['author'] = optional($request->user())->name ?? 'Admin';
        }
        if (Schema::hasColumn($table, 'author_name') && empty($payload['author_name'])) {
            $payload['author_name'] = optional($request->user())->name ?? 'Admin';
        }

        if (Schema::hasColumn($table, 'created_at')) {
            $payload['created_at'] = now();
        }
        if (Schema::hasColumn($table, 'updated_at')) {
            $payload['updated_at'] = now();
        }

        try {
            DB::table($table)->insert($payload);
        } catch (\Throwable $e) {
            if (str_contains($e->getMessage(), '23502') && Schema::hasColumn($table, 'id') && ! array_key_exists('id', $payload)) {
                $payload['id'] = ((int) DB::table($table)->max('id')) + 1;
                DB::table($table)->insert($payload);
            } else {
                throw $e;
            }
        }

        return redirect('/admin/news')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $table = $this->resolveNewsTable();
        abort_unless($table, 404);

        $item = DB::table($table)->where('id', $id)->first();
        abort_unless($item, 404);

        $meta = $this->buildMeta('edit');
        $search = '';
        $modul = 'berita';

        $view = $this->resolveView([
            'admin.news.edit',
            'admin.berita.edit',
            'admin.kelola-data',
        ]);

        abort_unless($view, 404);

        return view($view, compact('item', 'meta', 'search', 'modul'));
    }

    public function update(Request $request, $id)
    {
        $table = $this->resolveNewsTable();
        abort_unless($table, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [];
        foreach (['title', 'excerpt', 'body', 'published_at'] as $col) {
            if (array_key_exists($col, $data) && Schema::hasColumn($table, $col)) {
                $payload[$col] = $data[$col];
            }
        }

        if (Schema::hasColumn($table, 'excerpt') && array_key_exists('excerpt', $payload) && $payload['excerpt'] === null) {
            unset($payload['excerpt']);
        }

        if ($request->hasFile('thumbnail')) {
            $thumbnailUrl = $this->storeThumbnail($request);

            if (Schema::hasColumn($table, 'thumbnail')) {
                $payload['thumbnail'] = $thumbnailUrl;
            }
            if (Schema::hasColumn($table, 'image')) {
                $payload['image'] = $thumbnailUrl;
            }
        }

        if (Schema::hasColumn($table, 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table($table)->where('id', $id)->update($payload);

        return redirect('/admin/news')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $table = $this->resolveNewsTable();
        abort_unless($table, 404);

        DB::table($table)->where('id', $id)->delete();

        return redirect('/admin/news')->with('success', 'Berita berhasil dihapus.');
    }

    private function storeThumbnail(Request $request): string
    {
        $file = $request->file('thumbnail');
        $ext = $file->extension() ?: 'jpg';
        $path = 'news/' . Str::random(32) . '.' . $ext;

        $supabaseUrl = rtrim((string) env('SUPABASE_URL'), '/');
        $serviceKey = (string) (env('SUPABASE_SERVICE_ROLE_KEY') ?: env('SUPABASE_KEY'));
        $bucket = (string) (env('SUPABASE_BUCKET') ?: 'portal');

        if ($supabaseUrl !== '' && $serviceKey !== '') {
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $serviceKey,
                'apikey' => $serviceKey,
                'Content-Type' => $mime,
                'x-upsert' => 'true',
            ])->withBody(file_get_contents($file->getRealPath()), $mime)
                ->post("{$supabaseUrl}/storage/v1/object/{$bucket}/{$path}");

            if ($response->successful()) {
                return "{$supabaseUrl}/storage/v1/object/public/{$bucket}/{$path}";
            }

            throw new \RuntimeException('Gagal upload ke Supabase: ' . $response->body());
        }

        $disk = config('filesystems.default') === 'local' ? 'public' : config('filesystems.default');
        $stored = $file->storeAs('news', basename($path), $disk);

        return Storage::disk($disk)->url($stored);
    }

    private function buildMeta(string $mode): array
    {
        $headers = ['Judul', 'Ringkasan', 'Tanggal', 'Status', 'Aksi'];
        $fields = [
            'title' => ['label' => 'Judul Berita', 'type' => 'text', 'required' => true],
            'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2],
            'body' => ['label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 5, 'required' => true],
            'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'datetime-local'],
            'thumbnail' => ['label' => 'Thumbnail', 'type' => 'file', 'required' => true],
        ];

        return match ($mode) {
            'create' => [
                'title' => 'Tambah Berita',
                'desc' => 'Buat berita baru untuk portal.',
                'button' => 'Simpan Berita',
                'formTitle' => 'Tambah Berita',
                'section' => 'berita',
                'resource' => 'admin.news',
                'headers' => $headers,
                'fields' => $fields,
            ],
            'edit' => [
                'title' => 'Edit Berita',
                'desc' => 'Perbarui isi atau gambar berita.',
                'button' => 'Update Berita',
                'formTitle' => 'Edit Berita',
                'section' => 'berita',
                'resource' => 'admin.news',
                'headers' => $headers,
                'fields' => $fields,
            ],
            default => [
                'title' => 'Kelola Berita',
                'desc' => 'Tambah, ubah, dan hapus data berita.',
                'button' => 'Tambah Berita',
                'formTitle' => 'Form Berita',
                'section' => 'berita',
                'resource' => 'admin.news',
                'headers' => $headers,
                'fields' => $fields,
            ],
        };
    }

    private function resolveNewsTable(): ?string
    {
        foreach (['news', 'berita', 'posts', 'articles'] as $candidate) {
            if (Schema::hasTable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function resolveView(array $candidates): ?string
    {
        foreach ($candidates as $view) {
            if (view()->exists($view)) {
                return $view;
            }
        }

        return null;
    }
}
