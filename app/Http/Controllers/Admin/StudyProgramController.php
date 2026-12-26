<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreStudyProgramRequest;
use App\Http\Requests\Admin\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StudyProgramController extends BaseModuleController
{
    public function __construct()
    {
        $this->authorizeResource(StudyProgram::class, 'study_program');
    }

    public function index(Request $request): View
    {
        return $this->indexView('prodi', $request);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('admin.study-programs.index');
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['user_id'] = $request->user()->id;
        $data['image'] = $this->syncMedia($request->file('image'), null, 'study-programs');

        StudyProgram::create($data);

        return $this->redirectSuccess('prodi', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Request $request, StudyProgram $studyProgram): View
    {
        return $this->indexView('prodi', $request, $studyProgram);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['image'] = $this->syncMedia($request->file('image'), $studyProgram->image, 'study-programs');

        $studyProgram->update($data);

        return $this->redirectSuccess('prodi', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteMedia($studyProgram->image);
        $studyProgram->delete();

        return $this->redirectSuccess('prodi', 'Program studi berhasil dihapus.');
    }
}
