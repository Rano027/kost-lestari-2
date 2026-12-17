
<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\Booking;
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

        if (Tenant::where('booking_id', $booking->id)->exists()) {
            return redirect()
                ->route('admin.tenants.index')
                ->with('error', 'Booking ini sudah terdaftar sebagai penyewa.');
        }

        return view('admin.tenants.create', compact('booking'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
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
                    'booking_id' => 'Booking belum disetujui.',
                ]);
            }

            if (Tenant::where('booking_id', $booking->id)->exists()) {
                throw ValidationException::withMessages([
                    'booking_id' => 'Booking ini sudah memiliki data penyewa.',
                ]);
            }

            $user = new User();
            $user->name = $booking->name;
            $user->email = $validated['email'];
            $user->password = \Illuminate\Support\Str::random(64);
            $user->role = 'tenant';
            $user->save();

            return Tenant::create([
                'user_id' => $user->id,
                'booking_id' => $booking->id,
                'room_id' => $booking->room_id,
                'name' => $booking->name,
                'phone' => $booking->phone,
                'move_in_date' => $validated['move_in_date'],
                'move_out_date' => $validated['move_out_date'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
            ]);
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
