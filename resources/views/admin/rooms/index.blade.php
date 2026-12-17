@extends('layouts.admin')

@php
    // Urutkan kamar secara alami: Kamar 2, Kamar 3, ... Kamar 10 (bukan 1, 10, 11, 2)
    $rooms = $rooms->sortBy('room_number', SORT_NATURAL)->values();

    $totalRooms       = $rooms->count();
    $availableRooms   = $rooms->where('status', 'available')->count();
    $occupiedRooms    = $rooms->where('status', 'occupied')->count();
    $maintenanceRooms = $rooms->where('status', 'maintenance')->count();
@endphp

@section('title', 'Kelola Kamar')
@section('page_title', 'Kelola Kamar')
@section('page_subtitle', 'Kelola data kamar, harga, dan status ketersediaan kamar Lestari Kost.')

@section('styles')
    <style>
        .room-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .room-stat {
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

        .room-stat small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .room-stat strong {
            display: block;
            font-size: 24px;
            color: #0f172a;
            line-height: 1.1;
        }

        .room-stat .stat-dot {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .room-stat .stat-dot svg {
            width: 21px;
            height: 21px;
        }

        .stat-dot.blue { background: #dbeafe; color: #2563eb; }
        .stat-dot.green { background: #dcfce7; color: #15803d; }
        .stat-dot.red { background: #fee2e2; color: #dc2626; }
        .stat-dot.amber { background: #fef3c7; color: #d97706; }

        .card-head-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #16a34a;
            color: #ffffff;
            padding: 9px 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            transition: .18s;
        }

        .btn-add:hover {
            background: #15803d;
        }

        .room-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .room-actions form {
            margin: 0;
        }

        .room-btn {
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

        .room-btn.to-occupied { background: #fef3c7; color: #b45309; }
        .room-btn.to-available { background: #dcfce7; color: #15803d; }
        .room-btn.edit { background: #e0e7ff; color: #4338ca; }
        .room-btn.delete { background: #fee2e2; color: #b91c1c; }
        .room-btn:hover { filter: brightness(.96); }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 36px 18px !important;
        }

        @media (max-width: 1000px) {
            .room-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 550px) {
            .room-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="room-stats">
        <div class="room-stat">
            <div>
                <small>Total Kamar</small>
                <strong>{{ $totalRooms }}</strong>
            </div>
            <span class="stat-dot blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M7 8h4M7 12h4M7 16h4M3 21h18"/></svg>
            </span>
        </div>

        <div class="room-stat">
            <div>
                <small>Tersedia</small>
                <strong style="color: #15803d;">{{ $availableRooms }}</strong>
            </div>
            <span class="stat-dot green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
        </div>

        <div class="room-stat">
            <div>
                <small>Terisi</small>
                <strong style="color: #dc2626;">{{ $occupiedRooms }}</strong>
            </div>
            <span class="stat-dot red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
            </span>
        </div>

        <div class="room-stat">
            <div>
                <small>Perbaikan</small>
                <strong style="color: #d97706;">{{ $maintenanceRooms }}</strong>
            </div>
            <span class="stat-dot amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 0-5 5L4 17l3 3 5.7-5.7a4 4 0 0 0 5-5l-2.3 2.3-2-2z"/></svg>
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Daftar Kamar</h3>
                <p>Semua data kamar Lestari Kost</p>
            </div>

            <div class="card-head-actions">
                <a href="{{ route('admin.rooms.create') }}" class="btn-add">+ Tambah Kamar</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No. Kamar</th>
                        <th>Nama</th>
                        <th>Harga / bulan</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>
                                <strong>{{ $room->room_number }}</strong>
                            </td>

                            <td>{{ $room->name ?? '-' }}</td>

                            <td>
                                @if ($room->price)
                                    Rp {{ number_format($room->price, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if ($room->status === 'available')
                                    <span class="badge approved">Tersedia</span>
                                @elseif ($room->status === 'occupied')
                                    <span class="badge rejected">Terisi</span>
                                @else
                                    <span class="badge pending">Perbaikan</span>
                                @endif
                            </td>

                            <td>
                                <div class="room-actions">
                                    <form action="{{ route('admin.rooms.toggle', $room->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        @if ($room->status === 'available')
                                            <button type="submit" class="room-btn to-occupied">Tandai Terisi</button>
                                        @else
                                            <button type="submit" class="room-btn to-available">Tandai Tersedia</button>
                                        @endif
                                    </form>

                                    <a href="{{ route('admin.rooms.edit', $room->id) }}" class="room-btn edit">Edit</a>

                                    <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST"
                                          onsubmit="return confirm('Hapus {{ $room->room_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="room-btn delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">
                                Belum ada kamar. Klik "Tambah Kamar" untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
