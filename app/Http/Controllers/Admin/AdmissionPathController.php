<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdmissionPathRequest;
use App\Models\AdmissionPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionPathController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), ['published', 'draft'], true)
            ? (string) $request->query('status')
            : 'all';

        $paths = AdmissionPath::query()
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query): void {
                $builder->where('name', 'like', '%'.$query.'%')
                    ->orWhere('code', 'like', '%'.$query.'%')
                    ->orWhere('slug', 'like', '%'.$query.'%');
            }))
            ->when($status === 'published', fn ($builder) => $builder->where('is_published', true))
            ->when($status === 'draft', fn ($builder) => $builder->where('is_published', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admission-paths.index', compact('paths', 'query', 'status'));
    }

    public function create(): View
    {
        return view('admin.admission-paths.form', ['path' => null]);
    }

    public function store(AdmissionPathRequest $request): RedirectResponse
    {
        AdmissionPath::create($request->validated());

        return redirect()->route('admin.admission-paths.index')->with('status', 'Jalur seleksi berhasil ditambahkan.');
    }

    public function show(AdmissionPath $admissionPath): View
    {
        return view('admin.admission-paths.show', ['path' => $admissionPath]);
    }

    public function edit(AdmissionPath $admissionPath): View
    {
        return view('admin.admission-paths.form', ['path' => $admissionPath]);
    }

    public function update(AdmissionPathRequest $request, AdmissionPath $admissionPath): RedirectResponse
    {
        $admissionPath->update($request->validated());

        return redirect()->route('admin.admission-paths.index')->with('status', 'Jalur seleksi berhasil diperbarui.');
    }

    public function destroy(AdmissionPath $admissionPath): RedirectResponse
    {
        $admissionPath->delete();

        return redirect()->route('admin.admission-paths.index')->with('status', 'Jalur seleksi berhasil dihapus.');
    }
}
