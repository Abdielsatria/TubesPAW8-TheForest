<?php

namespace App\Http\Controllers;

use App\Models\Wahana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminWahanaController extends Controller
{
    // Halaman Publik: /wahana
    public function publicIndex()
    {
        $wahanas = Wahana::orderBy('id', 'asc')->get();
        return view('wahana.index', compact('wahanas'));
    }

    // Halaman CMS Admin: /admin/wahana
    public function index()
    {
        $wahanas = Wahana::orderBy('id', 'asc')->get();
        return view('admin.wahana.index', compact('wahanas'));
    }

    public function create()
    {
        return view('admin.wahana.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:100',
            'tagline'   => 'required|string|max:100',
            'deskripsi' => 'required|string|max:500',
            'foto'      => 'required|image|mimes:webp,jpg,jpeg,png|max:1228',
            'tags'      => 'nullable|array',
            'tags.*'    => 'nullable|string|max:50',
        ], [
            'judul.required'     => 'Judul wahana wajib diisi.',
            'tagline.required'   => 'Tagline highlight wajib diisi.',
            'deskripsi.required' => 'Deskripsi singkat wajib diisi.',
            'foto.required'      => 'Foto utama wahana wajib diunggah.',
            'foto.mimes'         => 'Format foto harus WEBP, JPG, JPEG, atau PNG.',
            'foto.max'           => 'Ukuran foto maksimal 1.2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/wahana'), $filename);
            $fotoPath = 'uploads/wahana/' . $filename;
        }

        $tags = array_values(array_filter($request->input('tags', []), fn($t) => trim($t) !== ''));

        Wahana::create([
            'judul'     => $validated['judul'],
            'tagline'   => strtoupper($validated['tagline']),
            'deskripsi' => $validated['deskripsi'],
            'foto'      => $fotoPath,
            'tags'      => $tags,
        ]);

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Wahana & fasilitas baru berhasil ditambahkan.');
    }

    public function edit(Wahana $wahana)
    {
        return view('admin.wahana.edit', compact('wahana'));
    }

    public function update(Request $request, Wahana $wahana)
    {
        $validated = $request->validate([
            'judul'     => 'required|string|max:100',
            'tagline'   => 'required|string|max:100',
            'deskripsi' => 'required|string|max:500',
            'foto'      => 'nullable|image|mimes:webp,jpg,jpeg,png|max:1228',
            'tags'      => 'nullable|array',
            'tags.*'    => 'nullable|string|max:50',
        ], [
            'judul.required'     => 'Judul wahana wajib diisi.',
            'tagline.required'   => 'Tagline highlight wajib diisi.',
            'deskripsi.required' => 'Deskripsi singkat wajib diisi.',
            'foto.mimes'         => 'Format foto harus WEBP, JPG, JPEG, atau PNG.',
            'foto.max'           => 'Ukuran foto maksimal 1.2 MB.',
        ]);

        $fotoPath = $wahana->foto;
        if ($request->hasFile('foto')) {
            if ($wahana->foto && str_starts_with($wahana->foto, 'uploads/wahana/') && File::exists(public_path($wahana->foto))) {
                File::delete(public_path($wahana->foto));
            }
            $file = $request->file('foto');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/wahana'), $filename);
            $fotoPath = 'uploads/wahana/' . $filename;
        }

        $tags = array_values(array_filter($request->input('tags', []), fn($t) => trim($t) !== ''));

        $wahana->update([
            'judul'     => $validated['judul'],
            'tagline'   => strtoupper($validated['tagline']),
            'deskripsi' => $validated['deskripsi'],
            'foto'      => $fotoPath,
            'tags'      => $tags,
        ]);

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Data wahana & fasilitas berhasil diperbarui.');
    }

    public function destroy(Wahana $wahana)
    {
        if ($wahana->foto && str_starts_with($wahana->foto, 'uploads/wahana/') && File::exists(public_path($wahana->foto))) {
            File::delete(public_path($wahana->foto));
        }

        $wahana->delete();

        return redirect()->route('admin.wahana.index')
            ->with('success', 'Wahana berhasil dihapus.');
    }
}