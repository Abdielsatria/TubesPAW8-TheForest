<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wahana;

class WahanaApiController extends Controller
{
    public function index()
    {
        $wahanas = Wahana::orderBy('id', 'asc')->get()->map(function ($item) {
            return [
                'id'        => $item->id,
                'judul'     => $item->judul,
                'tagline'   => $item->tagline,
                'deskripsi' => $item->deskripsi,
                'foto_url'  => $item->foto ? asset($item->foto) : null,
                'tags'      => $item->tags ?? [],
            ];
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Daftar wahana & fasilitas berhasil diambil',
            'total'   => $wahanas->count(),
            'data'    => $wahanas,
        ]);
    }

    public function show($id)
    {
        $wahana = Wahana::find($id);

        if (!$wahana) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Wahana tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'        => $wahana->id,
                'judul'     => $wahana->judul,
                'tagline'   => $wahana->tagline,
                'deskripsi' => $wahana->deskripsi,
                'foto_url'  => $wahana->foto ? asset($wahana->foto) : null,
                'tags'      => $wahana->tags ?? [],
            ],
        ]);
    }
}