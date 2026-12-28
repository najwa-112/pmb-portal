<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use App\Models\News;
use App\Support\SlugGenerator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AnnouncementRequest extends FormRequest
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
                    Announcement::class,
                    (string) $this->input('title'),
                    $ignoreId,
                    [News::class]
                ),
            ]);
        }

        $body = $this->input('body');
        if (is_string($body)) {
            $paragraphs = array_values(array_filter(
                array_map('trim', preg_split('/\R+/', $body) ?: []),
                fn (string $paragraph): bool => $paragraph !== ''
            ));
            $this->merge(['body' => $paragraphs]);
        }

        $isPublished = $this->boolean('is_published');
        $this->merge(['is_published' => $isPublished]);

        if ($isPublished && ! filled($this->input('published_at'))) {
            $this->merge(['published_at' => now()->format('Y-m-d\TH:i')]);
        }
        if (! $isPublished) {
            $this->merge(['published_at' => null]);
        }

        if (! filled($this->input('image_alt')) && $this->hasFile('image')) {
            $this->merge(['image_alt' => (string) $this->input('title')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $uniqueSlug = Rule::unique('announcements', 'slug');
        $ignoreId = $this->routeParameterId();
        if ($ignoreId !== null) {
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:191', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'category' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'array', 'min:1'],
            'body.*' => ['string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'is_published' => ['sometimes', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        // Berita dan pengumuman berbagi rute detail /berita/{slug}.
        $validator->after(function (Validator $validator): void {
            $slug = $this->input('slug');
            if (! is_string($slug) || $slug === '' || $validator->errors()->has('slug')) {
                return;
            }

            if (News::query()->where('slug', $slug)->exists()) {
                $validator->errors()->add('slug', 'Slug ini sudah digunakan oleh berita. Gunakan slug lain.');
            }
        });
    }

    private function routeParameterId(): ?int
    {
        $value = $this->route('announcement');

        if ($value instanceof Announcement) {
            return $value->getKey();
        }

        return is_numeric($value) ? (int) $value : null;
    }
}
