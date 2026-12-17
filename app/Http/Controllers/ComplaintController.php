<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Room;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function create()
    {
        $rooms = Room::all()
            ->sortBy('room_number', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('complaints.create', compact('rooms'));
    }

    public function adminIndex()
    {
        $complaints = Complaint::with('room')
            ->latest()
            ->get();

        $totalComplaints = $complaints->count();
        $newComplaints = $complaints->where('status', 'new')->count();
        $processingComplaints = $complaints->where('status', 'processing')->count();
        $resolvedComplaints = $complaints->where('status', 'resolved')->count();

        return view('admin.complaints.index', compact(
            'complaints',
            'totalComplaints',
            'newComplaints',
            'processingComplaints',
            'resolvedComplaints'
        ));
    }

    public function realtimeData()
    {
        $complaints = Complaint::with('room')
            ->latest()
            ->get();

        return response()->json([
            'stats' => [
                'total' => $complaints->count(),
                'new' => $complaints->where('status', 'new')->count(),
                'processing' => $complaints->where('status', 'processing')->count(),
                'resolved' => $complaints->where('status', 'resolved')->count(),
            ],
            'complaints' => $complaints->map(function (Complaint $complaint) {
                return [
                    'id' => $complaint->id,
                    'created_at' => $complaint->created_at->format('d/m/Y H:i:s'),
                    'name' => $complaint->name,
                    'phone' => $complaint->phone,
                    'room' => $complaint->room->room_number ?? '-',
                    'description' => $complaint->description,
                    'status' => $complaint->status,
                    'update_url' => route('admin.complaints.updateStatus', $complaint->id),
                ];
            })->values(),
            'server_time' => now()->format('d/m/Y H:i:s'),
        ]);
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,processing,resolved',
        ]);

        $complaint->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function store(Request $request)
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

        // Cegah pengaduan tersimpan ganda jika form terkirim dua kali
        $isDuplicate = Complaint::where('room_id', $validated['room_id'])
            ->where('name', $validated['name'])
            ->where('phone', $validated['phone'])
            ->where('description', $validated['description'])
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();

        if (! $isDuplicate) {
            Complaint::create([
                'room_id' => $validated['room_id'],
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'category' => 'other',
                'description' => $validated['description'],
                'status' => 'new',
            ]);
        }

        return redirect()
            ->route('complaints.create')
            ->with('success', 'Pengaduan berhasil dikirim. Pengelola akan segera menindaklanjuti.');
    }
}
