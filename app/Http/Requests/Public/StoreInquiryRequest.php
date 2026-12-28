<?php

namespace App\Http\Requests\Public;

use App\Models\AdmissionPath;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Selalu kembalikan pengunjung ke halaman formulir meskipun tidak ada header Referer.
     */
    protected function getRedirectUrl(): string
    {
        return route('public.form-minat');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'asal_sekolah' => ['required', 'string', 'max:255'],
            'program_studi' => [
                'required',
                'string',
                'max:255',
                Rule::exists('study_programs', 'slug')->where('is_published', true),
            ],
            'jalur_seleksi' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if ($value === 'konsultasi') {
                        return;
                    }

                    $exists = AdmissionPath::query()
                        ->where('slug', $value)
                        ->where('is_published', true)
                        ->exists();

                    if (! $exists) {
                        $fail('Jalur seleksi yang dipilih tidak valid.');
                    }
                },
            ],
            'pesan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'nama lengkap',
            'email' => 'email',
            'whatsapp' => 'nomor WhatsApp',
            'asal_sekolah' => 'asal sekolah',
            'program_studi' => 'program studi',
            'jalur_seleksi' => 'jalur seleksi',
            'pesan' => 'pesan',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.string' => 'Nama lengkap harus berupa teks.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.string' => 'Nomor WhatsApp harus berupa teks.',
            'whatsapp.max' => 'Nomor WhatsApp maksimal 30 karakter.',
            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'asal_sekolah.string' => 'Asal sekolah harus berupa teks.',
            'asal_sekolah.max' => 'Asal sekolah maksimal 255 karakter.',
            'program_studi.required' => 'Pilih program studi yang diminati.',
            'program_studi.exists' => 'Program studi yang dipilih tidak valid.',
            'jalur_seleksi.required' => 'Pilih jalur seleksi yang diminati.',
            'pesan.string' => 'Pesan harus berupa teks.',
            'pesan.max' => 'Pesan maksimal 2000 karakter.',
        ];
    }
}
