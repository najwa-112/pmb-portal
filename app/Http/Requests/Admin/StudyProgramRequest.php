<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isEditor();
    }

    protected function prepareForValidation(): void
    {
        $ignoreId = $this->routeParameterId();

        if (filled($this->input('slug'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        } else {
            $this->merge([
                'slug' => SlugGenerator::uniqueFor(
                    StudyProgram::class,
                    (string) $this->input('name'),
                    $ignoreId
                ),
            ]);
        }

        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->input('sort_order') === null || $this->input('sort_order') === ''
                ? 0
                : (int) $this->input('sort_order'),
        ]);

        $topics = $this->input('topics');
        if (is_string($topics)) {
            $items = array_values(array_filter(
                array_map('trim', preg_split('/\R+|,/', $topics) ?: []),
                fn (string $topic): bool => $topic !== ''
            ));
            $this->merge(['topics' => $items]);
        }

        if (! filled($this->input('image_alt')) && $this->hasFile('image')) {
            $this->merge(['image_alt' => (string) $this->input('name')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $uniqueSlug = Rule::unique('study_programs', 'slug');
        $ignoreId = $this->routeParameterId();
        if ($ignoreId !== null) {
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'degree' => ['required', 'string', 'max:10', Rule::in([StudyProgram::DEGREE_D3, StudyProgram::DEGREE_D4])],
            'field' => ['nullable', 'string', 'max:100'],
            'department' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'topics' => ['nullable', 'array', 'max:10'],
            'topics.*' => ['string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    private function routeParameterId(): ?int
    {
        $value = $this->route('study_program');

        if ($value instanceof StudyProgram) {
            return $value->getKey();
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
