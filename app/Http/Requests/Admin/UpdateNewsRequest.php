<?php

namespace App\Http\Requests\Admin;

use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('news', 'slug')->ignore($this->route('news'))],
            'excerpt' => ['required', 'string'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('slug')) {
            $this->merge(['slug' => SlugGenerator::make((string) $this->input('title'), 'news', $this->route('news')?->id)]);
        }

        $this->merge(['published_at' => blank($this->input('published_at')) ? null : str_replace('T', ' ', (string) $this->input('published_at'))]);
    }
}
