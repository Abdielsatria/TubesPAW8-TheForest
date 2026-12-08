<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserApiController extends Controller
{
    // GET /api/users (Ambil semua data admin)
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'total' => $users->count(),
            'data' => $users,
        ], 200);
    }

    // GET /api/users/{id} (Ambil detail 1 admin berdasarkan ID)
    public function show($id)
    {
        $user = User::select('id', 'name', 'email', 'role', 'created_at', 'updated_at')
            ->find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data admin tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $user,
        ], 200);
    }
}