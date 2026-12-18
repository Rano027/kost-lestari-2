<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with(['room', 'booking', 'user'])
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
            'email' => 'required|email|max:255|unique:users,email',
            'move_in_date' => 'required|date',
            'move_out_date' => 'nullable|date|after_or_equal:move_in_date',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        $tenant = DB::transaction(function () use ($validated) {
            $booking = Booking::lockForUpdate()
                ->findOrFail($validated['booking_id']);

            if ($booking->status !== 'approved') {
                throw ValidationException::withMessages([
                    'booking_id' => 'Hanya booking yang sudah disetujui yang dapat dijadikan penyewa.',
                ]);
            }

            if ($booking->tenant()->exists()) {
                throw ValidationException::withMessages([
                    'booking_id' => 'Booking ini sudah dijadikan penyewa.',
                ]);
            }

            $moveOutDate = $validated['move_out_date'] ?? null;

            if (empty($moveOutDate)) {
                $moveOutDate = \Carbon\Carbon::parse($validated['move_in_date'])
                    ->addMonthsNoOverflow((int) $booking->duration)
                    ->format('Y-m-d');
            }

            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = \Illuminate\Support\Str::random(64);
            $user->role = 'tenant';
            $user->save();

            $tenant = Tenant::create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'room_id' => $validated['room_id'],
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'move_in_date' => $validated['move_in_date'],
                'move_out_date' => $moveOutDate,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $previousRoomId = $booking->room_id;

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

            return $tenant;
        });

        $user = $tenant->user;
        $activationUrl = null;
        $emailSent = false;

        try {
            $token = Password::createToken($user);

            $activationUrl = route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]);

            $user->sendPasswordResetNotification($token);
            $emailSent = true;
        } catch (Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('admin.tenants.index')
            ->with('success', 'Data penyewa dan akun penghuni berhasil dibuat.')
            ->with('activation_url', $activationUrl)
            ->with('activation_email_sent', $emailSent);
    }
}
