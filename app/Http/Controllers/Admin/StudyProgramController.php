<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $degree = in_array($request->query('degree'), [StudyProgram::DEGREE_D3, StudyProgram::DEGREE_D4], true)
            ? (string) $request->query('degree')
            : 'all';

        $programs = StudyProgram::query()
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query): void {
                $builder->where('name', 'like', '%'.$query.'%')
                    ->orWhere('department', 'like', '%'.$query.'%')
                    ->orWhere('slug', 'like', '%'.$query.'%');
            }))
            ->when($degree !== 'all', fn ($builder) => $builder->where('degree', $degree))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'query', 'degree'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => null]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'study-programs');
        }

        StudyProgram::create($data);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function show(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.show', ['program' => $studyProgram]);
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $oldImage = $studyProgram->image_path;
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = ImageUploader::store($request->file('image'), 'study-programs');
        }

        $studyProgram->update($data);

        if ($request->hasFile('image') && $oldImage !== ($data['image_path'] ?? null)) {
            ImageUploader::delete($oldImage);
        }

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $image = $studyProgram->image_path;
        $studyProgram->delete();
        ImageUploader::delete($image);

        return redirect()->route('admin.study-programs.index')->with('status', 'Program studi berhasil dihapus.');
    }
}
