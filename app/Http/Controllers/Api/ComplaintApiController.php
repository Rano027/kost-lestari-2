<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ComplaintApiController extends Controller
{
    // Mengambil seluruh daftar kamar untuk form pengaduan
    public function rooms(): JsonResponse
    {
        $rooms = Room::all()
            ->sortBy('room_number', SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(function ($room) {
                return [
                    'id' => $room->id,
                    'room_number' => $room->room_number,
                    'name' => $room->name,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Daftar kamar berhasil diambil.',
            'data' => $rooms,
        ]);
    }

    // Menyimpan pengaduan dari frontend Next.js
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'room_id' => 'required|exists:rooms,id',
            'description' => 'required|string',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'No WhatsApp wajib diisi.',
            'room_id.required' => 'No kamar wajib dipilih.',
            'room_id.exists' => 'Kamar tidak ditemukan.',
            'description.required' => 'Isi keluhan wajib diisi.',
        ]);

        // Mencegah pengaduan ganda dalam waktu 10 detik
        $isDuplicate = Complaint::where('room_id', $validated['room_id'])
            ->where('name', $validated['name'])
            ->where('phone', $validated['phone'])
            ->where('description', $validated['description'])
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();

        if ($isDuplicate) {
            return response()->json([
                'success' => true,
                'message' => 'Pengaduan sebelumnya sudah berhasil diterima.',
            ]);
        }

        $complaint = Complaint::create([
            'room_id' => $validated['room_id'],
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'category' => 'other',
            'description' => $validated['description'],
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengaduan berhasil dikirim. Pengelola akan segera menindaklanjuti.',
            'data' => [
                'id' => $complaint->id,
                'name' => $complaint->name,
                'room_id' => $complaint->room_id,
                'status' => $complaint->status,
            ],
        ], 201);
    }
}
