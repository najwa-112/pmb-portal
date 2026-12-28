<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InquiryStatusRequest;
use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $status = in_array($request->query('status'), [
            Inquiry::STATUS_BARU,
            Inquiry::STATUS_DIPROSES,
            Inquiry::STATUS_SELESAI,
        ], true) ? (string) $request->query('status') : 'all';

        $pathOptions = AdmissionPath::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('name', 'slug')
            ->all();

        $path = in_array($request->query('path'), array_keys($pathOptions), true)
            ? (string) $request->query('path')
            : 'all';

        $inquiries = Inquiry::query()
            ->with(['admissionPath', 'studyProgram'])
            ->when($query !== '', fn ($builder) => $builder->where(function ($builder) use ($query): void {
                $builder->where('name', 'like', '%'.$query.'%')
                    ->orWhere('email', 'like', '%'.$query.'%')
                    ->orWhere('whatsapp', 'like', '%'.$query.'%')
                    ->orWhere('school_name', 'like', '%'.$query.'%');
            }))
            ->when($status !== 'all', fn ($builder) => $builder->where('status', $status))
            ->when($path !== 'all', fn ($builder) => $builder->where(function ($builder) use ($path): void {
                $builder->where('admission_path', $path)
                    ->orWhereHas('admissionPath', fn ($relation) => $relation->where('slug', $path));
            }))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inquiries.index', compact(
            'inquiries',
            'query',
            'status',
            'path',
            'pathOptions'
        ));
    }

    public function show(Inquiry $inquiry): View
    {
        $inquiry->load(['admissionPath', 'studyProgram']);

        return view('admin.inquiries.show', compact('inquiry'));
    }

    public function edit(Inquiry $inquiry): View
    {
        return view('admin.inquiries.form', compact('inquiry'));
    }

    public function update(InquiryStatusRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update($request->validated());

        return redirect()->route('admin.inquiries.index')->with('status', 'Status data minat berhasil diperbarui.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('status', 'Data minat berhasil dihapus.');
    }
}
