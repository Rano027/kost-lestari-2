@extends('layouts.admin')

@section('title', 'Data Booking')
@section('page_title', 'Data Booking')
@section('page_subtitle', 'Kelola pengajuan booking kamar Lestari Kost.')

@section('styles')
    <style>
        .booking-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .booking-stat {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 19px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .booking-stat small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .booking-stat strong {
            display: block;
            font-size: 24px;
            color: #0f172a;
            line-height: 1.1;
        }

        .booking-stat .stat-dot {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .booking-stat .stat-dot svg {
            width: 21px;
            height: 21px;
        }

        .stat-dot.blue { background: #dbeafe; color: #2563eb; }
        .stat-dot.green { background: #dcfce7; color: #15803d; }
        .stat-dot.amber { background: #fef3c7; color: #d97706; }
        .stat-dot.red { background: #fee2e2; color: #dc2626; }

        .proof-thumb {
            display: block;
            width: 86px;
            height: 66px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            transition: transform 0.15s ease;
        }

        .proof-thumb:hover {
            transform: scale(1.05);
        }

        .proof-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.75);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 1000;
        }

        .proof-modal.show {
            display: flex;
        }

        .proof-modal-content {
            position: relative;
            max-width: 90vw;
            max-height: 90vh;
            background: white;
            padding: 12px;
            border-radius: 14px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.4);
        }

        .proof-modal-content img {
            display: block;
            max-width: calc(90vw - 24px);
            max-height: calc(90vh - 24px);
            object-fit: contain;
            border-radius: 8px;
        }

        .proof-modal-close {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: #dc2626;
            color: white;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
            font-weight: 700;
        }

        .booking-actions {
            display: flex;
            gap: 7px;
            align-items: center;
            flex-wrap: wrap;
        }

        .booking-actions form {
            margin: 0;
        }

        .booking-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            padding: 7px 11px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            font-family: inherit;
            text-decoration: none;
        }

        .booking-btn.approve { background: #dcfce7; color: #15803d; }
        .booking-btn.reject { background: #fee2e2; color: #b91c1c; }
        .booking-btn.tenant { background: #dbeafe; color: #1d4ed8; }
        .booking-btn:hover { filter: brightness(.96); }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 36px 18px !important;
        }

        .muted-text {
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 1000px) {
            .booking-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .booking-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $totalBookings = $bookings->count();
        $pendingBookings = $bookings->where('status', 'pending')->count();
        $approvedBookings = $bookings->where('status', 'approved')->count();
        $rejectedBookings = $bookings->where('status', 'rejected')->count();

        $statusLabels = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
        ];
    @endphp

    <div class="booking-stats">
        <div class="booking-stat">
            <div>
                <small>Total Booking</small>
                <strong>{{ $totalBookings }}</strong>
            </div>
            <span class="stat-dot blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            </span>
        </div>

        <div class="booking-stat">
            <div>
                <small>Pending</small>
                <strong style="color: #d97706;">{{ $pendingBookings }}</strong>
            </div>
            <span class="stat-dot amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>

        <div class="booking-stat">
            <div>
                <small>Approved</small>
                <strong style="color: #15803d;">{{ $approvedBookings }}</strong>
            </div>
            <span class="stat-dot green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
        </div>

        <div class="booking-stat">
            <div>
                <small>Rejected</small>
                <strong style="color: #dc2626;">{{ $rejectedBookings }}</strong>
            </div>
            <span class="stat-dot red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Daftar Pengajuan Booking</h3>
                <p>Data booking yang belum dijadikan penyewa</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Booking</th>
                        <th>Nama</th>
                        <th>WhatsApp</th>
                        <th>Kamar</th>
                        <th>Tanggal Masuk</th>
                        <th>Durasi</th>
                        <th>Pembayaran</th>
                        <th>Bukti Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                            </td>

                            <td>{{ $booking->name }}</td>

                            <td>{{ $booking->phone }}</td>

                            <td>Kamar {{ $booking->room->room_number ?? '-' }}</td>

                            <td style="white-space: nowrap;">
                                {{ \Carbon\Carbon::parse($booking->move_in_date)->format('d/m/Y') }}
                            </td>

                            <td>{{ $booking->duration }} bulan</td>

                            <td>
                                @if ($booking->payment_method)
                                    <strong>{{ $booking->payment_method_label }}</strong>
                                    @if ($booking->payment_account_number)
                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">
                                            No. Rek: {{ $booking->payment_account_number }}
                                        </div>
                                    @endif
                                    <div style="font-size: 12px; margin-top: 2px;">
                                        Rp {{ number_format((float) $booking->payment_amount, 0, ',', '.') }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($booking->payment_proof)
                                    <img
                                        src="{{ asset($booking->payment_proof) }}"
                                        alt="Bukti pembayaran {{ $booking->name }}"
                                        class="proof-thumb"
                                        onclick="openProofModal(this.src)"
                                    >
                                @else
                                    <span class="muted-text">{{ $booking->payment_method === 'tunai' ? 'Tunai' : '-' }}</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge {{ $booking->status }}">
                                    {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                </span>
                            </td>

                            <td>
                                @if ($booking->status === 'pending')
                                    <div class="booking-actions">
                                        <form action="{{ route('admin.bookings.approve', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="booking-btn approve">Approve</button>
                                        </form>

                                        <form action="{{ route('admin.bookings.reject', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="booking-btn reject">Reject</button>
                                        </form>
                                    </div>
                                @elseif ($booking->status === 'approved')
                                    <a href="{{ route('admin.tenants.create', $booking->id) }}" class="booking-btn tenant">
                                        Jadikan Penyewa
                                    </a>
                                @else
                                    <span class="muted-text">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-row">
                                Belum ada data booking.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="proof-modal" id="proof-modal" onclick="closeProofModal(event)">
        <div class="proof-modal-content">
            <button
                type="button"
                class="proof-modal-close"
                onclick="closeProofModal(event)"
                aria-label="Tutup"
            >
                &times;
            </button>

            <img id="proof-modal-image" src="" alt="Bukti pembayaran">
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function openProofModal(src) {
            document.getElementById('proof-modal-image').src = src;
            document.getElementById('proof-modal').classList.add('show');
        }

        function closeProofModal(event) {
            if (event.target.id === 'proof-modal' || event.target.classList.contains('proof-modal-close')) {
                document.getElementById('proof-modal').classList.remove('show');
                document.getElementById('proof-modal-image').src = '';
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.getElementById('proof-modal').classList.remove('show');
            }
        });
    </script>
@endsection
