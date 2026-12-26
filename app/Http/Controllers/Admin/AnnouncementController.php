<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnnouncementController extends BaseModuleController
{
    public function __construct()
    {
        $this->authorizeResource(Announcement::class, 'announcement');
    }

    public function index(Request $request): View
    {
        return $this->indexView('pengumuman', $request);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.announcements.index');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->safe()->all();
        $data['user_id'] = $request->user()->id;

        Announcement::create($data);

        return $this->redirectSuccess('pengumuman', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Request $request, Announcement $announcement): View
    {
        return $this->indexView('pengumuman', $request, $announcement);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($request->safe()->all());

        return $this->redirectSuccess('pengumuman', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return $this->redirectSuccess('pengumuman', 'Pengumuman berhasil dihapus.');
    }
}
