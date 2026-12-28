<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsController extends BaseModuleController
{
    public function __construct()
    {
        $this->authorizeResource(News::class, 'news');
    }

    public function index(Request $request): View
    {
        return $this->indexView('berita', $request);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.news.index');
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');
        $data['user_id'] = $request->user()->id;
        $data['thumbnail'] = $this->syncMedia($request->file('thumbnail'), null, 'news');

        News::create($data);

        return $this->redirectSuccess('berita', 'Berita berhasil ditambahkan.');
    }

    public function edit(Request $request, News $news): View
    {
        return $this->indexView('berita', $request, $news);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail');
        $data['thumbnail'] = $this->syncMedia($request->file('thumbnail'), $news->thumbnail, 'news');

        $news->update($data);

        return $this->redirectSuccess('berita', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->deleteMedia($news->thumbnail);
        $news->delete();

        return $this->redirectSuccess('berita', 'Berita berhasil dihapus.');
    }
}
