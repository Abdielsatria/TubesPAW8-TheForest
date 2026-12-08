<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPromoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $promos = Promo::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                      ->orWhere('subtitle', 'like', "%{$search}%")
                      ->orWhere('price_label', 'like', "%{$search}%");
            })
            ->when($category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.promos.index', compact('promos', 'search', 'category'));
    }

    public function create()
    {
        return view('admin.promos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'in:Tiket Reguler,Promo Spesial,Paket Keluarga,Paket Rombongan'],
            'price_label' => ['required', 'string', 'max:100'],
            'unit_label' => ['required', 'string', 'max:50'],
            'valid_until' => ['nullable', 'date'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama paket tiket atau promo wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'price_label.required' => 'Label harga wajib diisi (contoh: Rp 25.000).',
            'unit_label.required' => 'Satuan harga wajib diisi (contoh: /orang).',
            'valid_until.date' => 'Format tanggal masa berlaku tidak valid.',
            'banner.image' => 'File banner harus berupa gambar.',
            'banner.mimes' => 'Format gambar hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'banner.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $request->file('banner')->store('promos', 'public');
        }

        Promo::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'],
            'price_label' => $validated['price_label'],
            'unit_label' => $validated['unit_label'],
            'valid_until' => $validated['valid_until'] ?? null,
            'facilities' => $validated['facilities'] ?? null,
            'banner_path' => $bannerPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Paket tiket & promo baru berhasil ditambahkan.');
    }

    public function edit(Promo $promo)
    {
        return view('admin.promos.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'in:Tiket Reguler,Promo Spesial,Paket Keluarga,Paket Rombongan'],
            'price_label' => ['required', 'string', 'max:100'],
            'unit_label' => ['required', 'string', 'max:50'],
            'valid_until' => ['nullable', 'date'],
            'facilities' => ['nullable', 'string', 'max:2000'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Nama paket tiket atau promo wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'price_label.required' => 'Label harga wajib diisi.',
            'unit_label.required' => 'Satuan harga wajib diisi.',
            'valid_until.date' => 'Format tanggal masa berlaku tidak valid.',
            'banner.image' => 'File banner harus berupa gambar.',
            'banner.mimes' => 'Format gambar hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'banner.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $bannerPath = $promo->banner_path;
        if ($request->hasFile('banner')) {
            if ($bannerPath && Storage::disk('public')->exists($bannerPath)) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $request->file('banner')->store('promos', 'public');
        }

        $promo->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'category' => $validated['category'],
            'price_label' => $validated['price_label'],
            'unit_label' => $validated['unit_label'],
            'valid_until' => $validated['valid_until'] ?? null,
            'facilities' => $validated['facilities'] ?? null,
            'banner_path' => $bannerPath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.promo.index')
            ->with('success', 'Data paket tiket & promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->banner_path && Storage::disk('public')->exists($promo->banner_path)) {
            Storage::disk('public')->delete($promo->banner_path);
        }

        $promo->delete();

        return redirect()->route('admin.promo.index')
            ->with('success', 'Paket tiket & promo berhasil dihapus.');
    }
}
