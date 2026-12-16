<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Data Pengaduan
        </h2>
    </x-slot>

    <style>
        .cp-wrap { max-width: 1200px; margin: 0 auto; padding: 28px 16px 60px; }

        .cp-flash { background: #14532d; color: #bbf7d0; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }

        .cp-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        .cp-stat { background: #1f2937; border-radius: 12px; padding: 16px 18px; }
        .cp-stat small { display: block; color: #9ca3af; font-size: 13px; margin-bottom: 4px; }
        .cp-stat strong { font-size: 26px; color: #f9fafb; }
        .cp-stat.red strong { color: #f87171; }
        .cp-stat.amber strong { color: #fbbf24; }
        .cp-stat.green strong { color: #4ade80; }

        .cp-card { background: #1f2937; border-radius: 14px; overflow: hidden; }
        .cp-card-head { padding: 18px 22px; border-bottom: 1px solid #374151; }
        .cp-card-head h3 { color: #f9fafb; font-size: 17px; font-weight: 600; }

        .cp-scroll { overflow-x: auto; }
        .cp-table { width: 100%; border-collapse: collapse; font-size: 14px; color: #d1d5db; }
        .cp-table th { text-align: left; padding: 13px 22px; background: #374151; color: #d1d5db; font-size: 12px; letter-spacing: .05em; text-transform: uppercase; white-space: nowrap; }
        .cp-table td { padding: 14px 22px; border-top: 1px solid #374151; vertical-align: top; }
        .cp-table tbody tr:hover { background: #263244; }
        .cp-table .num { font-weight: 600; color: #f9fafb; white-space: nowrap; }
        .cp-table .col-action { text-align: right; }
        .cp-desc { max-width: 320px; white-space: pre-line; line-height: 1.5; }

        .cp-badge { display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
        .cp-badge.new { background: #fee2e2; color: #b91c1c; }
        .cp-badge.processing { background: #fef3c7; color: #b45309; }
        .cp-badge.resolved { background: #dcfce7; color: #15803d; }

        .cp-actions form { margin: 0; }
        .cp-btn { display: inline-block; border: 0; cursor: pointer; padding: 7px 14px; border-radius: 8px; font-size: 12px; font-weight: 700; line-height: 1.2; white-space: nowrap; }
        .cp-btn.process { background: #f59e0b; color: #1f2937; }
        .cp-btn.resolve { background: #22c55e; color: #052e16; }
        .cp-btn:hover { filter: brightness(1.1); }

        .cp-empty { text-align: center; color: #9ca3af; padding: 40px 20px; }

        @media (max-width: 800px) {
            .cp-stats { grid-template-columns: repeat(2, 1fr); }
        }
    </style>

    <div class="cp-wrap">

        @if (session('success'))
            <div class="cp-flash">{{ session('success') }}</div>
        @endif

        <div class="cp-stats">
            <div class="cp-stat"><small>Total Pengaduan</small><strong>{{ $totalComplaints }}</strong></div>
            <div class="cp-stat red"><small>Baru</small><strong>{{ $newComplaints }}</strong></div>
            <div class="cp-stat amber"><small>Diproses</small><strong>{{ $processingComplaints }}</strong></div>
            <div class="cp-stat green"><small>Selesai</small><strong>{{ $resolvedComplaints }}</strong></div>
        </div>

        <div class="cp-card">
            <div class="cp-card-head">
                <h3>Daftar Pengaduan Customer</h3>
            </div>

            <div class="cp-scroll">
                <table class="cp-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>No WhatsApp</th>
                            <th>Kamar</th>
                            <th>Isi Keluhan</th>
                            <th>Status</th>
                            <th class="col-action">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($complaints as $complaint)
                            <tr>
                                <td class="num">
                                    {{ $complaint->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>{{ $complaint->name }}</td>

                                <td>{{ $complaint->phone }}</td>

                                <td>{{ $complaint->room->room_number ?? '-' }}</td>

                                <td class="cp-desc">{{ $complaint->description }}</td>

                                <td>
                                    @if ($complaint->status === 'new')
                                        <span class="cp-badge new">Baru</span>
                                    @elseif ($complaint->status === 'processing')
                                        <span class="cp-badge processing">Diproses</span>
                                    @else
                                        <span class="cp-badge resolved">Selesai</span>
                                    @endif
                                </td>

                                <td class="col-action">
                                    <div class="cp-actions">
                                        @if ($complaint->status === 'new')
                                            <form action="{{ route('admin.complaints.updateStatus', $complaint->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="processing">
                                                <button type="submit" class="cp-btn process">Proses</button>
                                            </form>
                                        @elseif ($complaint->status === 'processing')
                                            <form action="{{ route('admin.complaints.updateStatus', $complaint->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="resolved">
                                                <button type="submit" class="cp-btn resolve">Selesaikan</button>
                                            </form>
                                        @else
                                            <span style="color: #9ca3af; font-size: 12px;">Sudah selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="cp-empty">
                                    Belum ada pengaduan dari customer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
