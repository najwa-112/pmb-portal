<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true)
            ? (string) $request->query('status')
            : 'all';

        $facilities = Facility::query()
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query): void {
                $builder->where('name', 'like', '%'.$query.'%')
                    ->orWhere('category', 'like', '%'.$query.'%')
                    ->orWhere('slug', 'like', '%'.$query.'%');
            }))
            ->when($status === 'published', fn ($builder) => $builder->where('is_published', true))
            ->when($status === 'draft', fn ($builder) => $builder->where('is_published', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'query', 'status'));
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => null]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'facilities');
        }

        Facility::create($data);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function show(Facility $facility): View
    {
        return view('admin.facilities.show', compact('facility'));
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $oldImage = $facility->image_path;
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'facilities');
        }

        $facility->update($data);

        if ($request->hasFile('image') && $oldImage !== ($data['image_path'] ?? null)) {
            ImageUploader::delete($oldImage);
        }

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $image = $facility->image_path;
        $facility->delete();
        ImageUploader::delete($image);

        return redirect()->route('admin.facilities.index')->with('status', 'Fasilitas berhasil dihapus.');
    }
}
