<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Inquiry;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan jumlah data sesuai hak akses pengguna.
     */
    public function index(): View
    {
        $user = auth()->user();

        $cards = [
            [
                'label' => 'Berita',
                'count' => News::count(),
                'icon' => 'article',
            ],
            [
                'label' => 'Pengumuman',
                'count' => Announcement::count(),
                'icon' => 'campaign',
            ],
            [
                'label' => 'Program Studi',
                'count' => StudyProgram::count(),
                'icon' => 'school',
            ],
            [
                'label' => 'Fasilitas',
                'count' => Facility::count(),
                'icon' => 'apartment',
            ],
        ];

        if ($user?->isAdmin()) {
            $cards[] = [
                'label' => 'Jalur Seleksi',
                'count' => AdmissionPath::count(),
                'icon' => 'route',
            ];
            $cards[] = [
                'label' => 'Data Minat Calon Mahasiswa',
                'count' => Inquiry::count(),
                'icon' => 'assignment',
            ];
        }

        return view('admin.access', [
            'title' => 'Dashboard',
            'cards' => $cards,
        ]);
    }
}
