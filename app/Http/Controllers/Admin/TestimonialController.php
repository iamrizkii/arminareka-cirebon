<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()->ordered()->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        $testimonial = new Testimonial([
            'rating' => 5,
            'is_active' => true,
            'sort_order' => (Testimonial::max('sort_order') ?? 0) + 1,
        ]);

        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = PublicUpload::store($request->file('photo'), 'testimonials', $data['name']);
        }

        $data['is_active'] = $request->boolean('is_active');
        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);

        if ($request->hasFile('photo')) {
            PublicUpload::delete($testimonial->photo_path);
            $data['photo_path'] = PublicUpload::store($request->file('photo'), 'testimonials', $data['name']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        PublicUpload::delete($testimonial->photo_path);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
    }

    public function toggleActive(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_active' => ! $testimonial->is_active]);

        return back()->with('success', 'Status tampil testimoni berhasil diubah.');
    }

    private function validateTestimonial(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'program_label' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:1500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
