<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Legality;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalityController extends Controller
{
    public function index(): View
    {
        $legalities = Legality::query()->ordered()->paginate(12);

        return view('admin.legalities.index', compact('legalities'));
    }

    public function create(): View
    {
        $legality = new Legality([
            'icon_name' => 'shield-check',
            'is_active' => true,
            'sort_order' => (Legality::max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.legalities.form', compact('legality'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateLegality($request);

        if ($request->hasFile('document_file')) {
            $data['file_path'] = PublicUpload::store($request->file('document_file'), 'legalities', $data['title']);
        }

        $data['is_active'] = $request->boolean('is_active');
        Legality::query()->create($data);

        return redirect()->route('admin.legalities.index')->with('success', 'Data legalitas berhasil ditambahkan.');
    }

    public function edit(Legality $legality): View
    {
        return view('admin.legalities.form', compact('legality'));
    }

    public function update(Request $request, Legality $legality): RedirectResponse
    {
        $data = $this->validateLegality($request);

        if ($request->hasFile('document_file')) {
            PublicUpload::delete($legality->file_path);
            $data['file_path'] = PublicUpload::store($request->file('document_file'), 'legalities', $data['title']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $legality->update($data);

        return redirect()->route('admin.legalities.index')->with('success', 'Data legalitas berhasil diperbarui.');
    }

    public function destroy(Legality $legality): RedirectResponse
    {
        PublicUpload::delete($legality->file_path);
        $legality->delete();

        return redirect()->route('admin.legalities.index')->with('success', 'Data legalitas berhasil dihapus.');
    }

    public function toggleActive(Legality $legality): RedirectResponse
    {
        $legality->update(['is_active' => ! $legality->is_active]);

        return back()->with('success', 'Status tampil legalitas berhasil diubah.');
    }

    private function validateLegality(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'number_year' => ['nullable', 'string', 'max:255'],
            'issued_date' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'badge_text' => ['nullable', 'string', 'max:80'],
            'icon_name' => ['nullable', 'string', 'max:60'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
