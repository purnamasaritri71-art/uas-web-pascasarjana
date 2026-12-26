<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('study_programs', 'slug')->ignore($this->route('study_program'))],
            'degree' => ['required', Rule::in([StudyProgram::DEGREE_S2, StudyProgram::DEGREE_S3])],
            'accreditation' => ['nullable', 'string', 'max:50'],
            'summary' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $this->merge(['slug' => SlugGenerator::make((string) $this->input('name'), 'study_programs', $this->route('study_program')?->id)]);
        }
    }
}
