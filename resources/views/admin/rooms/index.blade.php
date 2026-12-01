@php
    // Urutkan kamar secara alami: Kamar 2, Kamar 3, ... Kamar 10 (bukan 1, 10, 11, 2)
    $rooms = $rooms->sortBy('room_number', SORT_NATURAL)->values();

    $totalRooms       = $rooms->count();
    $availableRooms   = $rooms->where('status', 'available')->count();
    $occupiedRooms    = $rooms->where('status', 'occupied')->count();
    $maintenanceRooms = $rooms->where('status', 'maintenance')->count();
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Kelola Kamar
        </h2>
    </x-slot>

    {{-- CSS khusus halaman ini (tidak bergantung pada build Tailwind) --}}
    <style>
        .ra-wrap { max-width: 1200px; margin: 0 auto; padding: 28px 16px 60px; }

        .ra-flash { background: #14532d; color: #bbf7d0; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }

        .ra-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        .ra-stat { background: #1f2937; border-radius: 12px; padding: 16px 18px; }
        .ra-stat small { display: block; color: #9ca3af; font-size: 13px; margin-bottom: 4px; }
        .ra-stat strong { font-size: 26px; color: #f9fafb; }
        .ra-stat.green strong { color: #4ade80; }
        .ra-stat.red strong { color: #f87171; }
        .ra-stat.amber strong { color: #fbbf24; }

        .ra-card { background: #1f2937; border-radius: 14px; overflow: hidden; }
        .ra-card-head { display: flex; justify-content: space-between; align-items: center; padding: 18px 22px; border-bottom: 1px solid #374151; }
        .ra-card-head h3 { color: #f9fafb; font-size: 17px; font-weight: 600; }

        .ra-add { background: #4f46e5; color: #fff; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; }
        .ra-add:hover { background: #6366f1; }

        .ra-scroll { overflow-x: auto; }
        .ra-table { width: 100%; border-collapse: collapse; font-size: 14px; color: #d1d5db; }
        .ra-table th { text-align: left; padding: 13px 22px; background: #374151; color: #d1d5db; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; white-space: nowrap; }
        .ra-table td { padding: 14px 22px; border-top: 1px solid #374151; vertical-align: middle; }
        .ra-table tbody tr:hover { background: #263244; }
        .ra-table .num { font-weight: 600; color: #f9fafb; white-space: nowrap; }
        .ra-table .col-action { text-align: right; }

        .ra-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .ra-badge.available { background: #dcfce7; color: #15803d; }
        .ra-badge.occupied { background: #fee2e2; color: #b91c1c; }
        .ra-badge.maintenance { background: #fef3c7; color: #b45309; }

        .ra-actions { display: flex; justify-content: flex-end; align-items: center; gap: 8px; }
        .ra-actions form { margin: 0; }
        .ra-btn { display: inline-block; border: 0; cursor: pointer; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; line-height: 1.2; white-space: nowrap; }
        .ra-btn.to-occupied { background: #f59e0b; color: #1f2937; }
        .ra-btn.to-available { background: #22c55e; color: #052e16; }
        .ra-btn.edit { background: #4f46e5; color: #fff; }
        .ra-btn.delete { background: #dc2626; color: #fff; }
        .ra-btn:hover { filter: brightness(1.1); }

        .ra-empty { text-align: center; color: #9ca3af; padding: 40px 20px; }

        @media (max-width: 800px) {
            .ra-stats { grid-template-columns: repeat(2, 1fr); }
        }
    </style>

    <div class="ra-wrap">

        {{-- Pesan sukses --}}
        @if (session('success'))
            <div class="ra-flash">{{ session('success') }}</div>
        @endif

        {{-- Ringkasan --}}
        <div class="ra-stats">
            <div class="ra-stat"><small>Total Kamar</small><strong>{{ $totalRooms }}</strong></div>
            <div class="ra-stat green"><small>Tersedia</small><strong>{{ $availableRooms }}</strong></div>
            <div class="ra-stat red"><small>Terisi</small><strong>{{ $occupiedRooms }}</strong></div>
            <div class="ra-stat amber"><small>Perbaikan</small><strong>{{ $maintenanceRooms }}</strong></div>
        </div>

        {{-- Tabel kamar --}}
        <div class="ra-card">
            <div class="ra-card-head">
                <h3>Daftar Kamar</h3>
                <a href="{{ route('admin.rooms.create') }}" class="ra-add">+ Tambah Kamar</a>
            </div>

            <div class="ra-scroll">
                <table class="ra-table">
                    <thead>
                        <tr>
                            <th>No. Kamar</th>
                            <th>Nama</th>
                            <th>Harga / bulan</th>
                            <th>Status</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($rooms as $room)
                            <tr>
                                <td class="num">{{ $room->room_number }}</td>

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
                                        <span class="ra-badge available">Tersedia</span>
                                    @elseif ($room->status === 'occupied')
                                        <span class="ra-badge occupied">Terisi</span>
                                    @else
                                        <span class="ra-badge maintenance">Perbaikan</span>
                                    @endif
                                </td>

                                <td class="col-action">
                                    <div class="ra-actions">

                                        {{-- Tombol cepat Tersedia <-> Terisi --}}
                                        <form action="{{ route('admin.rooms.toggle', $room->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            @if ($room->status === 'available')
                                                <button type="submit" class="ra-btn to-occupied">Tandai Terisi</button>
                                            @else
                                                <button type="submit" class="ra-btn to-available">Tandai Tersedia</button>
                                            @endif
                                        </form>

                                        <a href="{{ route('admin.rooms.edit', $room->id) }}" class="ra-btn edit">Edit</a>

                                        <form action="{{ route('admin.rooms.destroy', $room->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus {{ $room->room_number }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ra-btn delete">Hapus</button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="ra-empty">
                                    Belum ada kamar. Klik "Tambah Kamar" untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>