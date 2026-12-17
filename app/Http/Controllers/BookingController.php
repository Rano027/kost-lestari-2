<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Menampilkan form booking.
     */
    public function create(Room $room)
    {
        // Kamar hanya bisa dibooking jika tersedia
        if ($room->status !== 'available') {
            abort(404);
        }

        return view('bookings.create', compact('room'));
    }

    /**
     * Menyimpan booking.
     */
    public function store(Request $request, Room $room)
    {
        if ($room->status !== 'available') {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'move_in_date' => 'required|date',
            'duration' => 'required|integer|min:1',
            'payment_amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:gopay,dana,bank,tunai',
            'payment_bank' => 'nullable|required_if:payment_method,bank|in:mandiri,bca,bri',
            'payment_proof' => 'nullable|required_unless:payment_method,tunai|image|mimes:jpg,jpeg,png,webp|max:2048',
            'notes' => 'nullable|string|max:1000',
        ], [
            'payment_amount.required' => 'Nominal pembayaran wajib dihitung dari durasi sewa.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_bank.required_if' => 'Pilih bank untuk metode transfer bank.',
            'payment_bank.in' => 'Bank yang dipilih tidak valid.',
            'payment_proof.required' => 'Bukti pembayaran wajib diunggah.',
            'payment_proof.required_unless' => 'Bukti transfer wajib diunggah untuk pembayaran non-tunai.',
            'payment_proof.image' => 'Bukti pembayaran harus berupa gambar.',
            'payment_proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'payment_proof.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // Validasi nominal harga harus sesuai harga kamar x durasi sewa
        $expectedAmount = (float) ($room->price ?? 0) * (int) $validated['duration'];

        if (abs((float) $validated['payment_amount'] - $expectedAmount) > 0.01) {
            throw ValidationException::withMessages([
                'payment_amount' => 'Nominal pembayaran tidak sesuai dengan harga kamar dan durasi sewa.',
            ]);
        }

        // Simpan foto bukti pembayaran (tidak wajib untuk pembayaran tunai)
        $proofPath = null;

        if ($validated['payment_method'] !== 'tunai') {
            $proofFile = $request->file('payment_proof');
            $proofDirectory = public_path('images/payment-proofs');
            File::ensureDirectoryExists($proofDirectory);

            $proofFilename = 'bukti-'.time().'-'.uniqid().'.'.$proofFile->extension();
            $proofFile->move($proofDirectory, $proofFilename);
            $proofPath = 'images/payment-proofs/'.$proofFilename;
        }

        $booking = Booking::create([
            'room_id' => $room->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'move_in_date' => $validated['move_in_date'],
            'duration' => $validated['duration'],
            'payment_amount' => $expectedAmount,
            'payment_method' => $validated['payment_method'],
            'payment_bank' => $validated['payment_method'] === 'bank'
                ? $validated['payment_bank']
                : null,
            'payment_proof' => $proofPath,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        // Kode booking unik: tanggal + ID booking + kode acak
        do {
            $bookingCode = 'LK-'.now()->format('Ymd').'-'
                .str_pad($booking->id, 4, '0', STR_PAD_LEFT)
                .'-'.strtoupper(Str::random(6));
        } while (Booking::where('booking_code', $bookingCode)->exists());

        $booking->booking_code = $bookingCode;
        $booking->save();

        return view('bookings.success', compact(
            'booking',
            'bookingCode',
            'room'
        ));
    }

    public function checkForm()
    {
        return view('bookings.check');
    }

    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'booking_code' => 'required|string|max:100',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'phone.required' => 'No telepon wajib diisi.',
            'booking_code.required' => 'Kode booking wajib diisi.',
        ]);

        $bookingCode = strtoupper(trim($validated['booking_code']));

        $booking = Booking::where('booking_code', $bookingCode)
            ->where('name', trim($validated['name']))
            ->where('phone', trim($validated['phone']))
            ->with('room')
            ->first();

        if (! $booking) {
            return back()
                ->withInput()
                ->with('error', 'Data booking tidak ditemukan. Pastikan nama, no telepon, dan kode booking sudah sesuai.');
        }

        return view('bookings.status', compact('booking'));
    }

    public function adminIndex()
    {
        $bookings = Booking::with('room')
            ->whereDoesntHave('tenant')
            ->latest()
            ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function approve($id)
    {
        $booking = Booking::with('room')->findOrFail($id);

        // Pastikan booking masih pending
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini sudah diproses.');
        }

        $booking->update([
            'status' => 'approved',
        ]);

        // Ubah status kamar menjadi occupied
        $booking->room->update([
            'status' => 'occupied',
        ]);

        return back()->with('success', 'Booking berhasil disetujui.');
    }

    public function reject($id)
    {
        $booking = Booking::findOrFail($id);

        // Pastikan booking masih pending
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini sudah diproses.');
        }

        $booking->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Booking berhasil ditolak.');
    }
}
