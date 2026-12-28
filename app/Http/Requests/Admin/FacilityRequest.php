<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FacilityRequest extends FormRequest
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
                'slug' => SlugGenerator::uniqueFor(Facility::class, (string) $this->input('name'), $ignoreId),
            ]);
        }

        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'is_featured' => $this->boolean('is_featured'),
            'sort_order' => $this->input('sort_order') === null || $this->input('sort_order') === ''
                ? 0
                : (int) $this->input('sort_order'),
        ]);

        if (! filled($this->input('image_alt')) && $this->hasFile('image')) {
            $this->merge(['image_alt' => (string) $this->input('name')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $uniqueSlug = Rule::unique('facilities', 'slug');
        $ignoreId = $this->routeParameterId();
        if ($ignoreId !== null) {
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'category' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
        ];
    }

    private function routeParameterId(): ?int
    {
        $value = $this->route('facility');

        if ($value instanceof Facility) {
            return $value->getKey();
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
