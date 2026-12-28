<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AdmissionPath;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Support\PublicContent;
use App\Support\PublicContentPresenter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk merender halaman publik PMB Poliban.
 * Seluruh konten publik bersumber dari database melalui scope published.
 */
class PageController extends Controller
{
    private const ARCHIVE_PER_PAGE = 6;

    public function home(): View
    {
        return view('public.home', [
            'paths' => PublicContentPresenter::admissionPaths($this->publishedPaths()->take(3)->get()),
            'programs' => StudyProgram::query()
                ->published()
                ->orderBy('sort_order')
                ->orderBy('name')
                ->take(3)
                ->get(),
            'facilities' => PublicContentPresenter::facilities($this->publishedFacilities()->get()),
            'news' => PublicContentPresenter::news($this->publishedNews()->take(3)->get()),
            'announcements' => PublicContentPresenter::announcements($this->publishedAnnouncements()->take(3)->get()),
        ]);
    }

    public function profil(): View
    {
        return view('public.profil');
    }

    public function jalurSeleksi(): View
    {
        return view('public.jalur-seleksi', [
            'paths' => PublicContentPresenter::admissionPaths($this->publishedPaths()->get()),
            'announcements' => PublicContentPresenter::announcements($this->publishedAnnouncements()->take(3)->get()),
        ]);
    }

    public function programStudi(): View
    {
        $programs = StudyProgram::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('public.program-studi', [
            'd3Programs' => $programs->where('degree', StudyProgram::DEGREE_D3)->values(),
            'd4Programs' => $programs->where('degree', StudyProgram::DEGREE_D4)->values(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => PublicContentPresenter::facilities($this->publishedFacilities()->get()),
            'studentFacilities' => PublicContent::studentFacilities(),
        ]);
    }

    public function berita(Request $request): View
    {
        $news = PublicContentPresenter::news($this->publishedNews()->get());
        $announcements = PublicContentPresenter::announcements($this->publishedAnnouncements()->get());
        $archive = array_merge($news, $announcements);

        $filter = in_array($request->query('tipe'), ['berita', 'pengumuman'], true)
            ? $request->query('tipe')
            : 'semua';
        $query = trim((string) $request->query('q', ''));
        $needle = strtolower($query);

        $filtered = array_values(array_filter($archive, function (array $item) use ($filter, $needle) {
            if ($filter !== 'semua' && strtolower($item['type']) !== $filter) {
                return false;
            }

            if ($needle !== '' && ! str_contains(strtolower($item['title'].' '.$item['category'].' '.$item['excerpt']), $needle)) {
                return false;
            }

            return true;
        }));

        $perPage = self::ARCHIVE_PER_PAGE;
        $totalPages = max(1, (int) ceil(count($filtered) / $perPage));
        $page = min(max(1, (int) $request->query('halaman', 1)), $totalPages);
        $offset = ($page - 1) * $perPage;

        return view('public.berita', [
            'featuredNews' => $news[0] ?? null,
            'news' => array_slice($news, 1),
            'announcements' => $announcements,
            'items' => array_slice($filtered, $offset, $perPage),
            'filter' => $filter,
            'query' => $query,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalItems' => count($filtered),
        ]);
    }

    public function beritaDetail(string $slug): View
    {
        $news = $this->publishedNews()->where('slug', $slug)->first();
        $announcement = $news === null
            ? $this->publishedAnnouncements()->where('slug', $slug)->first()
            : null;

        $publication = match (true) {
            $news !== null => PublicContentPresenter::publication($news, 'Berita'),
            $announcement !== null => PublicContentPresenter::publication($announcement, 'Pengumuman'),
            default => null,
        };

        abort_unless($publication !== null, 404);

        $related = [];
        $seen = [$slug => true];
        $candidates = array_merge(
            PublicContentPresenter::news($this->publishedNews()->where('slug', '!=', $slug)->take(3)->get()),
            PublicContentPresenter::announcements($this->publishedAnnouncements()->where('slug', '!=', $slug)->take(3)->get())
        );

        foreach ($candidates as $item) {
            if (isset($seen[$item['slug']])) {
                continue;
            }

            $seen[$item['slug']] = true;
            $related[] = $item;

            if (count($related) >= 3) {
                break;
            }
        }

        return view('public.berita-detail', [
            'publication' => $publication,
            'related' => $related,
        ]);
    }

    public function formMinat(Request $request): View
    {
        $programs = StudyProgram::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $paths = PublicContentPresenter::admissionPaths($this->publishedPaths()->get());

        $programSlugs = $programs->pluck('slug')->all();
        $pathSlugs = array_column($paths, 'slug');

        $prodi = $request->query('prodi');
        $jalur = $request->query('jalur');

        $initial = [
            'nama_lengkap' => '',
            'email' => '',
            'whatsapp' => '',
            'asal_sekolah' => '',
            'program_studi' => in_array($prodi, $programSlugs, true) ? $prodi : '',
            'jalur_seleksi' => in_array($jalur, array_merge($pathSlugs, ['konsultasi']), true) ? $jalur : '',
            'pesan' => '',
        ];

        foreach (array_keys($initial) as $field) {
            if ($request->old($field) !== null) {
                $initial[$field] = (string) $request->old($field);
            }
        }

        return view('public.form-minat', [
            'programs' => $programs,
            'paths' => $paths,
            'initial' => $initial,
        ]);
    }

    /**
     * @return Builder<AdmissionPath>
     */
    private function publishedPaths(): Builder
    {
        return AdmissionPath::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * @return Builder<News>
     */
    private function publishedNews(): Builder
    {
        return News::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return Builder<Announcement>
     */
    private function publishedAnnouncements(): Builder
    {
        return Announcement::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return Builder<Facility>
     */
    private function publishedFacilities(): Builder
    {
        return Facility::query()
            ->published()
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
