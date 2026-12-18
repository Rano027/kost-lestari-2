<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class RoomApiController extends Controller
{
    public function index(): JsonResponse
    {
        $rooms = Room::where('status', 'available')
            ->get()
            ->sortBy('room_number', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kamar berhasil diambil.',
            'data' => $rooms,
        ]);
    }
}
