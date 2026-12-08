<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\JsonResponse;

class GalleryApiController extends Controller
{
    public function index(): JsonResponse
    {
        $galleries = Gallery::latest()->get()->map(function (Gallery $item) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'image_url' => asset($item->image_url),
                'created_at' => $item->created_at?->toISOString(),
                'updated_at' => $item->updated_at?->toISOString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar foto galeri berhasil diambil.',
            'total' => $galleries->count(),
            'data' => $galleries,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $gallery = Gallery::find($id);

        if (!$gallery) {
            return response()->json([
                'status' => 'error',
                'message' => 'Foto galeri tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail foto galeri berhasil diambil.',
            'data' => [
                'id' => $gallery->id,
                'title' => $gallery->title,
                'description' => $gallery->description,
                'image_url' => asset($gallery->image_url),
                'created_at' => $gallery->created_at?->toISOString(),
                'updated_at' => $gallery->updated_at?->toISOString(),
            ],
        ]);
    }
}