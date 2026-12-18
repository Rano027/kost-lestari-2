@extends('layouts.admin')

@section('title', 'Data Penyewa')
@section('page_title', 'Data Penyewa')
@section('page_subtitle', 'Kelola data penghuni Lestari Kost.')

@section('styles')
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .stat-card {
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

        .stat-card small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .stat-card strong {
            display: block;
            font-size: 24px;
            color: #0f172a;
            line-height: 1.1;
        }

        .stat-dot {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-dot svg {
            width: 21px;
            height: 21px;
        }

        .stat-dot.blue { background: #dbeafe; color: #2563eb; }
        .stat-dot.green { background: #dcfce7; color: #15803d; }
        .stat-dot.amber { background: #fef3c7; color: #d97706; }
        .stat-dot.red { background: #fee2e2; color: #dc2626; }

        .badge.inactive {
            background: #e2e8f0;
            color: #475569;
        }

        .booking-code {
            font-weight: 700;
            white-space: nowrap;
        }

        .booking-code small {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 500;
            margin-top: 2px;
        }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 36px 18px !important;
        }

        @media (max-width: 1000px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $totalTenants = $tenants->count();
        $activeTenants = $tenants->where('status', 'active')->count();
        $inactiveTenants = $tenants->where('status', 'inactive')->count();
        $occupiedRooms = $tenants->where('status', 'active')->pluck('room_id')->unique()->count();
    @endphp

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <small>Total Penyewa</small>
                <strong>{{ $totalTenants }}</strong>
            </div>
            <span class="stat-dot blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 1 0-1-5.8M17 20a5 5 0 0 0-3-4.6"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Penyewa Aktif</small>
                <strong style="color: #15803d;">{{ $activeTenants }}</strong>
            </div>
            <span class="stat-dot green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Penyewa Nonaktif</small>
                <strong style="color: #64748b;">{{ $inactiveTenants }}</strong>
            </div>
            <span class="stat-dot amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Kamar Dihuni</small>
                <strong style="color: #2563eb;">{{ $occupiedRooms }}</strong>
            </div>
            <span class="stat-dot red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M7 8h4M7 12h4M7 16h4M3 21h18"/></svg>
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Daftar Penyewa</h3>
                <p>Semua data penghuni Lestari Kost</p>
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
                        <th>Tanggal Keluar</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tenants as $tenant)
                        <tr>
                            <td>
                                <span class="booking-code">
                                    {{ $tenant->booking->booking_code ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <strong>{{ $tenant->name }}</strong>
                            </td>

                            <td>{{ $tenant->phone }}</td>

                            <td>{{ $tenant->room->room_number ?? '-' }}</td>

                            <td style="white-space: nowrap;">
                                {{ $tenant->move_in_date
                                    ? \Carbon\Carbon::parse($tenant->move_in_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td style="white-space: nowrap;">
                                {{ $tenant->move_out_date
                                    ? \Carbon\Carbon::parse($tenant->move_out_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if ($tenant->status === 'active')
                                    <span class="badge approved">Aktif</span>
                                @else
                                    <span class="badge inactive">Nonaktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">
                                Belum ada data penyewa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
