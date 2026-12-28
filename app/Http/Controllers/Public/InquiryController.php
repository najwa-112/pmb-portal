<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreInquiryRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $studyProgram = StudyProgram::query()
            ->where('slug', $validated['program_studi'])
            ->where('is_published', true)
            ->first();

        $admissionPath = null;
        $admissionPathValue = $validated['jalur_seleksi'];

        if ($admissionPathValue !== 'konsultasi') {
            $admissionPath = AdmissionPath::query()
                ->where('slug', $admissionPathValue)
                ->where('is_published', true)
                ->first();

            // Defensive fallback: Form Request sudah memvalidasi, tapi jangan menyimpan relasi tidak valid.
            $admissionPathValue = $admissionPath?->slug ?? 'konsultasi';
        }

        Inquiry::create([
            'name' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'school_name' => $validated['asal_sekolah'],
            'study_program' => $studyProgram?->slug ?? $validated['program_studi'],
            'admission_path' => $admissionPathValue,
            'admission_path_id' => $admissionPath?->id,
            'study_program_id' => $studyProgram?->id,
            'message' => $validated['pesan'] ?? null,
            'status' => Inquiry::STATUS_BARU,
        ]);

        return redirect()
            ->route('public.form-minat')
            ->with('success', 'Terima kasih. Data minat Anda berhasil dikirim dan tersimpan. Tim PMB dapat menindaklanjuti informasi ini sesuai kebutuhan.');
    }
}
