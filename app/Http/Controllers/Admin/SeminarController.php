<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreSeminarRequest;
use App\Http\Requests\Admin\UpdateSeminarRequest;
use App\Models\Seminar;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SeminarController extends BaseModuleController
{
    public function __construct()
    {
        $this->authorizeResource(Seminar::class, 'seminar');
    }

    public function index(Request $request): View
    {
        return $this->indexView('seminar', $request);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.seminars.index');
    }

    public function store(StoreSeminarRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('poster');
        $data['user_id'] = $request->user()->id;
        $data['poster'] = $this->syncMedia($request->file('poster'), null, 'seminars');

        Seminar::create($data);

        return $this->redirectSuccess('seminar', 'Jadwal seminar berhasil ditambahkan.');
    }

    public function edit(Request $request, Seminar $seminar): View
    {
        return $this->indexView('seminar', $request, $seminar);
    }

    public function update(UpdateSeminarRequest $request, Seminar $seminar): RedirectResponse
    {
        $data = $request->safe()->except('poster');
        $data['poster'] = $this->syncMedia($request->file('poster'), $seminar->poster, 'seminars');

        $seminar->update($data);

        return $this->redirectSuccess('seminar', 'Jadwal seminar berhasil diperbarui.');
    }

    public function destroy(Seminar $seminar): RedirectResponse
    {
        $this->deleteMedia($seminar->poster);
        $seminar->delete();

        return $this->redirectSuccess('seminar', 'Jadwal seminar berhasil dihapus.');
    }
}
