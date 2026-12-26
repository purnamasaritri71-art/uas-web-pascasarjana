<?php

namespace App\Http\Requests\Admin;

use App\Models\Seminar;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSeminarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('seminars', 'slug')->ignore($this->route('seminar'))],
            'speaker' => ['required', 'string', 'max:255'],
            'degree_level' => ['required', Rule::in([Seminar::LEVEL_S2, Seminar::LEVEL_S3, Seminar::LEVEL_UMUM])],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $this->merge(['slug' => SlugGenerator::make((string) $this->input('title'), 'seminars', $this->route('seminar')?->id)]);
        }

        $this->merge(['event_date' => blank($this->input('event_date')) ? null : str_replace('T', ' ', (string) $this->input('event_date'))]);
    }
}
