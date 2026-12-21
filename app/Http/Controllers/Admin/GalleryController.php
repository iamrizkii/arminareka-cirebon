<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Gallery::query()->ordered();

        if (in_array($request->get('type'), ['photo', 'video'], true)) {
            $query->where('type', $request->get('type'));
        }

        $galleries = $query->paginate(12)->withQueryString();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create(): View
    {
        $gallery = new Gallery(['type' => 'photo', 'is_active' => true, 'sort_order' => (Gallery::max('sort_order') ?? 0) + 1]);

        return view('admin.galleries.form', compact('gallery'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateGallery($request, isCreate: true);
        $subdir = $data['type'] === 'video' ? 'gallery/videos' : 'gallery/photos';

        $data['file_path'] = PublicUpload::store($request->file('media_file'), $subdir, $data['title']);

        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail_path'] = PublicUpload::store($request->file('thumbnail_file'), 'gallery/photos', $data['title'].'-thumb');
        }

        $data['is_active'] = $request->boolean('is_active');
        Gallery::query()->create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $this->validateGallery($request, isCreate: false);
        $subdir = $data['type'] === 'video' ? 'gallery/videos' : 'gallery/photos';

        if ($request->hasFile('media_file')) {
            PublicUpload::delete($gallery->file_path);
            $data['file_path'] = PublicUpload::store($request->file('media_file'), $subdir, $data['title']);
        }

        if ($request->hasFile('thumbnail_file')) {
            PublicUpload::delete($gallery->thumbnail_path);
            $data['thumbnail_path'] = PublicUpload::store($request->file('thumbnail_file'), 'gallery/photos', $data['title'].'-thumb');
        }

        $data['is_active'] = $request->boolean('is_active');
        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        PublicUpload::delete($gallery->file_path);
        PublicUpload::delete($gallery->thumbnail_path);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Item galeri berhasil dihapus.');
    }

    public function toggleActive(Gallery $gallery): RedirectResponse
    {
        $gallery->update(['is_active' => ! $gallery->is_active]);

        return back()->with('success', 'Status tampil galeri berhasil diubah.');
    }

    private function validateGallery(Request $request, bool $isCreate): array
    {
        $type = $request->input('type', 'photo');
        $mediaRule = $type === 'video'
            ? [$isCreate ? 'required' : 'nullable', 'file', 'mimetypes:video/mp4,video/quicktime', 'max:51200']
            : [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'];

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['photo', 'video'])],
            'media_file' => $mediaRule,
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
