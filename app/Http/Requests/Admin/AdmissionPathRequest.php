<?php

namespace App\Http\Requests\Admin;

use App\Models\AdmissionPath;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdmissionPathRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $ignoreId = $this->routeParameterId();

        if (filled($this->input('slug'))) {
            $this->merge(['slug' => Str::slug((string) $this->input('slug'))]);
        } else {
            $this->merge([
                'slug' => SlugGenerator::uniqueFor(
                    AdmissionPath::class,
                    (string) $this->input('name'),
                    $ignoreId
                ),
            ]);
        }

        $this->merge([
            'name' => $this->normalizeString($this->input('name')),
            'code' => $this->normalizeString($this->input('code')),
            'badge' => $this->normalizeString($this->input('badge')),
            'subtitle' => $this->normalizeString($this->input('subtitle')),
            'summary' => $this->normalizeString($this->input('summary')),
            'description' => $this->normalizeString($this->input('description')),
            'level' => $this->normalizeString($this->input('level')),
            'requirements' => $this->normalizeList($this->input('requirements')),
            'stages' => $this->normalizeList($this->input('stages')),
            'is_published' => $this->boolean('is_published'),
            'sort_order' => $this->normalizeSortOrder($this->input('sort_order')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $uniqueSlug = Rule::unique('admission_paths', 'slug');
        $ignoreId = $this->routeParameterId();
        if ($ignoreId !== null) {
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'code' => ['nullable', 'string', 'max:50'],
            'badge' => ['nullable', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:10000'],
            'level' => ['nullable', 'string', 'max:100'],
            'requirements' => ['nullable', 'array'],
            'requirements.*' => ['string', 'max:1000'],
            'stages' => ['nullable', 'array'],
            'stages.*' => ['string', 'max:1000'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
        ];
    }

    private function normalizeString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * Normalisasi requirements/stages menjadi array string untuk kolom JSON.
     * Menerima teks satu item per baris, JSON array, atau array dari form.
     *
     * @return array<int, string>|null
     */
    private function normalizeList(mixed $value): ?array
    {
        if (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed === '') {
                return null;
            }

            $decoded = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            } else {
                $value = preg_split('/\R+/', $trimmed) ?: [];
            }
        }

        if (! is_array($value)) {
            return null;
        }

        $items = [];
        foreach ($value as $item) {
            if (! is_string($item) && ! is_numeric($item)) {
                continue;
            }

            $line = trim((string) $item);
            if ($line !== '') {
                $items[] = $line;
            }
        }

        return $items === [] ? null : $items;
    }

    private function normalizeSortOrder(mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return 0;
        }

        return $value;
    }

    private function routeParameterId(): ?int
    {
        $value = $this->route('admission_path');

        if ($value instanceof AdmissionPath) {
            return $value->getKey();
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
