<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class TenantController extends Controller
{
        public function index()
    {
        $tenants = Tenant::with(['room', 'booking'])
            ->latest()
            ->get();

        return view('admin.tenants.index', compact('tenants'));
    }

    public function create($bookingId)
    {
        $booking = Booking::with('room')->findOrFail($bookingId);

        if ($booking->status !== 'approved') {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Hanya booking yang sudah disetujui yang dapat dijadikan penyewa.');
        }

        if ($booking->tenant()->exists()) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking ini sudah dijadikan penyewa.');
        }

        $rooms = Room::all()
            ->sortBy('room_number', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        return view('admin.tenants.create', compact('booking', 'rooms'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'booking_id' => 'required|exists:bookings,id',
        'room_id' => 'required|exists:rooms,id',
        'name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'move_in_date' => 'required|date',
        'move_out_date' => 'nullable|date|after_or_equal:move_in_date',
        'status' => 'required|in:active,inactive',
        'notes' => 'nullable|string',
    ]);

    $booking = Booking::findOrFail($validated['booking_id']);

    if (empty($validated['move_out_date'])) {
        $validated['move_out_date'] = \Carbon\Carbon::parse($validated['move_in_date'])
            ->addMonthsNoOverflow((int) $booking->duration)
            ->format('Y-m-d');
    }

    if ($booking->status !== 'approved') {
        return back()
            ->with('error', 'Hanya booking yang sudah disetujui yang dapat dijadikan penyewa.');
    }

    if ($booking->tenant()->exists()) {
        return back()
            ->with('error', 'Booking ini sudah dijadikan penyewa.');
    }

    $previousRoomId = $booking->room_id;

    Tenant::create($validated);

    $booking->update([
        'status' => 'completed',
    ]);

    // Kamar yang dipilih untuk penyewa otomatis menjadi terisi
    Room::whereKey($validated['room_id'])->update([
        'status' => 'occupied',
    ]);

    // Jika kamar penyewa berbeda dari kamar booking, kosongkan kamar booking lama
    // selama tidak ada penyewa aktif atau booking approved lain di kamar tersebut
    if ((int) $previousRoomId !== (int) $validated['room_id']) {
        $previousRoom = Room::find($previousRoomId);

        if (
            $previousRoom &&
            $previousRoom->status === 'occupied' &&
            !$previousRoom->tenants()->where('status', 'active')->exists() &&
            !$previousRoom->bookings()->where('status', 'approved')->exists()
        ) {
            $previousRoom->update([
                'status' => 'available',
            ]);
        }
    }

    return redirect()
        ->route('admin.tenants.index')
        ->with('success', 'Data penyewa berhasil ditambahkan.');
}
}