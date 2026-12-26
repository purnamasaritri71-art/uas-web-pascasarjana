<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreFacilityRequest;
use App\Http\Requests\Admin\UpdateFacilityRequest;
use App\Models\Facility;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FacilityController extends BaseModuleController
{
    public function __construct()
    {
        $this->authorizeResource(Facility::class, 'facility');
    }

    public function index(Request $request): View
    {
        return $this->indexView('fasilitas', $request);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.facilities.index');
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['user_id'] = $request->user()->id;
        $data['image'] = $this->syncMedia($request->file('image'), null, 'facilities');

        Facility::create($data);

        return $this->redirectSuccess('fasilitas', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Request $request, Facility $facility): View
    {
        return $this->indexView('fasilitas', $request, $facility);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = $this->syncMedia($request->file('image'), $facility->image, 'facilities');

        $facility->update($data);

        return $this->redirectSuccess('fasilitas', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->deleteMedia($facility->image);
        $facility->delete();

        return $this->redirectSuccess('fasilitas', 'Fasilitas berhasil dihapus.');
    }
}
