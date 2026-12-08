<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromoApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $promos = Promo::query()
            ->when($request->boolean('active_only', true), function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->input('category'));
            })
            ->latest()
            ->get()
            ->map(fn (Promo $promo) => $this->transformPromo($promo));

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar tiket dan promo berhasil diambil.',
            'total' => $promos->count(),
            'data' => $promos,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $promo = Promo::find($id);

        if (!$promo) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tiket atau promo tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail tiket dan promo berhasil diambil.',
            'data' => $this->transformPromo($promo),
        ]);
    }

    private function transformPromo(Promo $promo): array
    {
        return [
            'id' => $promo->id,
            'title' => $promo->title,
            'subtitle' => $promo->subtitle,
            'category' => $promo->category,
            'price_label' => $promo->price_label,
            'unit_label' => $promo->unit_label,
            'valid_until' => $promo->valid_until?->format('Y-m-d'),
            'facilities' => $promo->facility_list,
            'banner_url' => $promo->banner_url,
            'is_active' => $promo->is_active,
            'created_at' => $promo->created_at?->toISOString(),
            'updated_at' => $promo->updated_at?->toISOString(),
        ];
    }
}