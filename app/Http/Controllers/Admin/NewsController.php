<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true)
            ? (string) $request->query('status')
            : 'all';

        $news = News::query()
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query): void {
                $builder->where('title', 'like', '%'.$query.'%')
                    ->orWhere('category', 'like', '%'.$query.'%')
                    ->orWhere('slug', 'like', '%'.$query.'%');
            }))
            ->when($status === 'published', fn ($builder) => $builder->where('is_published', true))
            ->when($status === 'draft', fn ($builder) => $builder->where('is_published', false))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news', 'query', 'status'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => null]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'news');
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function show(News $news): View
    {
        return view('admin.news.show', compact('news'));
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $oldImage = $news->image_path;
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'news');
        }

        $news->update($data);

        if ($request->hasFile('image') && $oldImage !== ($data['image_path'] ?? null)) {
            ImageUploader::delete($oldImage);
        }

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $image = $news->image_path;
        $news->delete();
        ImageUploader::delete($image);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }
}
