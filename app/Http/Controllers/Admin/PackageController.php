<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $query = Package::query()->ordered();

        if ($search = trim((string) $request->get('q', ''))) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('airline', 'like', "%{$search}%")
                    ->orWhere('hotel_makkah', 'like', "%{$search}%")
                    ->orWhere('hotel_madinah', 'like', "%{$search}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $packages = $query->paginate(12)->withQueryString();
        $categories = Package::CATEGORIES;

        return view('admin.packages.index', compact('packages', 'categories'));
    }

    public function create(): View
    {
        $package = new Package(['is_active' => true, 'sort_order' => (Package::max('sort_order') ?? 0) + 1]);
        $categories = Package::CATEGORIES;

        return view('admin.packages.form', compact('package', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request, isCreate: true);
        $data['poster_path'] = PublicUpload::store($request->file('poster'), 'packages', $data['title']);
        $data['slug'] = Package::generateUniqueSlug($data['title']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        Package::query()->create($data);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        $categories = Package::CATEGORIES;

        return view('admin.packages.form', compact('package', 'categories'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validatePackage($request, isCreate: false);

        if ($request->hasFile('poster')) {
            PublicUpload::delete($package->poster_path);
            $data['poster_path'] = PublicUpload::store($request->file('poster'), 'packages', $data['title']);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        $package->update($data);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        PublicUpload::delete($package->poster_path);
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil dihapus.');
    }

    public function toggleActive(Package $package): RedirectResponse
    {
        $package->update(['is_active' => ! $package->is_active]);

        return back()->with('success', 'Status tampil paket berhasil diubah.');
    }

    private function validatePackage(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(Package::CATEGORIES)],
            'badge' => ['nullable', 'string', 'max:80'],
            'poster' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'duration' => ['nullable', 'string', 'max:100'],
            'hotel_makkah' => ['nullable', 'string', 'max:255'],
            'hotel_madinah' => ['nullable', 'string', 'max:255'],
            'airline' => ['nullable', 'string', 'max:255'],
            'departure_city' => ['nullable', 'string', 'max:120'],
            'starting_price' => ['nullable', 'integer', 'min:0'],
            'price_label' => ['nullable', 'string', 'max:120'],
            'price_quad' => ['nullable', 'string', 'max:160'],
            'price_triple' => ['nullable', 'string', 'max:160'],
            'price_double' => ['nullable', 'string', 'max:160'],
            'dp_info' => ['nullable', 'string', 'max:160'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'whatsapp_message' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
