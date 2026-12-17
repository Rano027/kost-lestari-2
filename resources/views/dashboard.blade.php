@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Selamat datang kembali, ' . (Auth::user()->name ?? 'Admin') . '. Berikut ringkasan Lestari Kost hari ini.')

@section('styles')
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 16px;
        }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 19px;
            display: flex;
            justify-content: space-between;
            gap: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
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
            font-size: 22px;
            color: #0f172a;
            line-height: 1.2;
        }

        .stat-card .stat-note {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 7px;
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon svg {
            width: 22px;
            height: 22px;
        }

        .stat-icon.green { background: #dcfce7; color: #15803d; }
        .stat-icon.red { background: #fee2e2; color: #dc2626; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.amber { background: #fef3c7; color: #d97706; }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }

        .mini-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .mini-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .mini-card small {
            display: block;
            color: #64748b;
            font-size: 11.5px;
            margin-bottom: 4px;
        }

        .mini-card strong {
            font-size: 20px;
            color: #0f172a;
        }

        .mini-card .mini-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.75fr) minmax(280px, 1fr);
            gap: 18px;
            margin-bottom: 18px;
        }

        .chart-wrap {
            padding: 0 18px 18px;
        }

        .chart-wrap svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .chart-legend {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            font-size: 12px;
            color: #64748b;
            margin-top: 8px;
        }

        .chart-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .legend-line {
            width: 18px;
            height: 3px;
            border-radius: 99px;
            display: inline-block;
        }

        .legend-line.income { background: #16a34a; }
        .legend-line.expense { background: #ef4444; }

        .side-card {
            display: flex;
            flex-direction: column;
        }

        .occupancy-body {
            padding: 4px 20px 20px;
        }

        .donut-wrap {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 6px 0 18px;
        }

        .donut {
            width: 118px;
            height: 118px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .donut::after {
            content: "";
            position: absolute;
            inset: 20px;
            background: #ffffff;
            border-radius: 50%;
        }

        .donut-center {
            position: relative;
            z-index: 1;
            text-align: center;
            line-height: 1.1;
        }

        .donut-center strong {
            display: block;
            font-size: 20px;
            color: #0f172a;
        }

        .donut-center span {
            font-size: 10px;
            color: #64748b;
        }

        .donut-legend {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 12px;
            color: #475569;
        }

        .donut-legend span {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .donut-legend i {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
        }

        .goal-item {
            margin-top: 13px;
        }

        .goal-top {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            color: #64748b;
            margin-bottom: 6px;
        }

        .goal-top strong {
            color: #1e293b;
        }

        .goal-track {
            height: 7px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .goal-fill {
            height: 100%;
            border-radius: 999px;
            background: #16a34a;
        }

        .goal-fill.blue { background: #3b82f6; }
        .goal-fill.amber { background: #f59e0b; }

        .bottom-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .table-link {
            color: #16a34a;
            font-size: 12px;
            font-weight: 700;
        }

        .table-link:hover {
            text-decoration: underline;
        }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 30px 18px !important;
        }

        .amount-income {
            color: #15803d;
            font-weight: 700;
            white-space: nowrap;
        }

        .amount-expense {
            color: #dc2626;
            font-weight: 700;
            white-space: nowrap;
        }

        @media (max-width: 1150px) {
            .stats-grid,
            .mini-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid,
            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .stats-grid,
            .mini-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $occupiedPct = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0;
        $availablePct = $totalRooms > 0 ? round(($availableRooms / $totalRooms) * 100) : 0;
        $maintenancePct = max(0, 100 - $occupiedPct - $availablePct);

        $donutStyle = 'conic-gradient(#16a34a 0% ' . $occupiedPct . '%, #3b82f6 ' . $occupiedPct . '% ' . ($occupiedPct + $availablePct) . '%, #f59e0b ' . ($occupiedPct + $availablePct) . '% 100%)';

        // Hitung titik grafik keuangan 6 bulan terakhir
        $chartWidth = 620;
        $chartHeight = 220;
        $padX = 24;
        $padTop = 18;
        $padBottom = 34;
        $usableW = $chartWidth - ($padX * 2);
        $usableH = $chartHeight - $padTop - $padBottom;
        $count = count($monthlyFinance);
        $maxVal = $maxFinance > 0 ? $maxFinance : 1;

        $incomePoints = [];
        $expensePoints = [];
        $incomePolygon = [];
        $expensePolygon = [];

        foreach ($monthlyFinance as $index => $monthData) {
            $x = $count > 1
                ? $padX + ($index * $usableW / ($count - 1))
                : $padX + ($usableW / 2);

            $incomeY = $padTop + $usableH * (1 - ($monthData['income'] / $maxVal));
            $expenseY = $padTop + $usableH * (1 - ($monthData['expense'] / $maxVal));

            $incomePoints[] = round($x, 1) . ',' . round($incomeY, 1);
            $expensePoints[] = round($x, 1) . ',' . round($expenseY, 1);
            $incomePolygon[] = round($x, 1) . ',' . round($incomeY, 1);
            $expensePolygon[] = round($x, 1) . ',' . round($expenseY, 1);
        }

        $baselineY = $chartHeight - $padBottom;

        if ($count > 0) {
            $firstX = $count > 1 ? $padX : $padX + ($usableW / 2);
            $lastX = $count > 1 ? $padX + $usableW : $padX + ($usableW / 2);
            $incomeArea = $firstX . ',' . $baselineY . ' ' . implode(' ', $incomePolygon) . ' ' . $lastX . ',' . $baselineY;
            $expenseArea = $firstX . ',' . $baselineY . ' ' . implode(' ', $expensePolygon) . ' ' . $lastX . ',' . $baselineY;
        } else {
            $incomeArea = '';
            $expenseArea = '';
        }

        $statusLabels = [
            'pending' => 'Pending',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'completed' => 'Completed',
        ];

        $complaintLabels = [
            'new' => 'Baru',
            'processing' => 'Diproses',
            'resolved' => 'Selesai',
        ];
    @endphp

    {{-- Kartu statistik keuangan & booking --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <small>Total Pemasukan</small>
                <strong>Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong>
                <span class="stat-note">
                    Bulan ini: Rp {{ number_format($monthlyIncome, 0, ',', '.') }}
                </span>
            </div>
            <span class="stat-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Total Pengeluaran</small>
                <strong>Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
                <span class="stat-note">
                    Bulan ini: Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
                </span>
            </div>
            <span class="stat-icon red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Saldo Bersih</small>
                <strong>Rp {{ number_format($balance, 0, ',', '.') }}</strong>
                <span class="stat-note">Pemasukan dikurangi pengeluaran</span>
            </div>
            <span class="stat-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M16 15h2"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Booking Menunggu Validasi</small>
                <strong>{{ $pendingBookings }}</strong>
                <span class="stat-note">{{ $approvedBookings }} booking sudah disetujui</span>
            </div>
            <span class="stat-icon amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>
    </div>

    {{-- Statistik operasional --}}
    <div class="mini-grid">
        <div class="mini-card">
            <div>
                <small>Total Kamar</small>
                <strong>{{ $totalRooms }}</strong>
            </div>
            <span class="mini-dot" style="background: #6366f1;"></span>
        </div>

        <div class="mini-card">
            <div>
                <small>Kamar Terisi</small>
                <strong>{{ $occupiedRooms }}</strong>
            </div>
            <span class="mini-dot" style="background: #16a34a;"></span>
        </div>

        <div class="mini-card">
            <div>
                <small>Kamar Tersedia</small>
                <strong>{{ $availableRooms }}</strong>
            </div>
            <span class="mini-dot" style="background: #3b82f6;"></span>
        </div>

        <div class="mini-card">
            <div>
                <small>Keluhan Baru</small>
                <strong>{{ $newComplaints }}</strong>
            </div>
            <span class="mini-dot" style="background: #ef4444;"></span>
        </div>
    </div>

    {{-- Grafik keuangan & status kamar --}}
    <div class="dashboard-grid">

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Ringkasan Pemasukan &amp; Pengeluaran</h3>
                    <p>6 bulan terakhir — pemasukan tersinkron otomatis dari booking yang sudah tervalidasi.</p>
                </div>
                <a href="{{ route('admin.finance.index') }}" class="table-link">Lihat Detail</a>
            </div>

            <div class="chart-wrap">
                <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Grafik pemasukan dan pengeluaran">
                    <defs>
                        <linearGradient id="incomeFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#16a34a" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#16a34a" stop-opacity="0.02"/>
                        </linearGradient>
                        <linearGradient id="expenseFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ef4444" stop-opacity="0.14"/>
                            <stop offset="100%" stop-color="#ef4444" stop-opacity="0.02"/>
                        </linearGradient>
                    </defs>

                    @for ($g = 0; $g <= 4; $g++)
                        @php
                            $gridY = $padTop + ($usableH / 4) * $g;
                        @endphp
                        <line x1="{{ $padX }}" y1="{{ $gridY }}" x2="{{ $chartWidth - $padX }}" y2="{{ $gridY }}" stroke="#e2e8f0" stroke-width="1" stroke-dasharray="4 4"/>
                    @endfor

                    @if ($incomeArea)
                        <polygon points="{{ $incomeArea }}" fill="url(#incomeFill)"/>
                        <polygon points="{{ $expenseArea }}" fill="url(#expenseFill)"/>
                        <polyline points="{{ implode(' ', $incomePoints) }}" fill="none" stroke="#16a34a" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <polyline points="{{ implode(' ', $expensePoints) }}" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="6 4"/>
                    @endif

                    @foreach ($monthlyFinance as $index => $monthData)
                        @php
                            $labelX = $count > 1
                                ? $padX + ($index * $usableW / ($count - 1))
                                : $padX + ($usableW / 2);
                        @endphp
                        <text x="{{ $labelX }}" y="{{ $chartHeight - 10 }}" text-anchor="middle" font-size="12" fill="#64748b">{{ $monthData['label'] }}</text>
                    @endforeach
                </svg>

                <div class="chart-legend">
                    <span><i class="legend-line income"></i> Pemasukan</span>
                    <span><i class="legend-line expense"></i> Pengeluaran</span>
                </div>
            </div>
        </div>

        <div class="card side-card">
            <div class="card-head">
                <div>
                    <h3>Status Kamar</h3>
                    <p>Kondisi kamar saat ini</p>
                </div>
            </div>

            <div class="occupancy-body">
                <div class="donut-wrap">
                    <div class="donut" style="background: {{ $donutStyle }};">
                        <div class="donut-center">
                            <strong>{{ $totalRooms }}</strong>
                            <span>Kamar</span>
                        </div>
                    </div>

                    <div class="donut-legend">
                        <span><i style="background:#16a34a;"></i> Terisi ({{ $occupiedRooms }})</span>
                        <span><i style="background:#3b82f6;"></i> Tersedia ({{ $availableRooms }})</span>
                        <span><i style="background:#f59e0b;"></i> Maintenance ({{ $maintenanceRooms }})</span>
                    </div>
                </div>

                <div class="goal-item">
                    <div class="goal-top">
                        <span>Kamar Terisi</span>
                        <strong>{{ $occupiedPct }}%</strong>
                    </div>
                    <div class="goal-track">
                        <div class="goal-fill" style="width: {{ $occupiedPct }}%;"></div>
                    </div>
                </div>

                <div class="goal-item">
                    <div class="goal-top">
                        <span>Kamar Tersedia</span>
                        <strong>{{ $availablePct }}%</strong>
                    </div>
                    <div class="goal-track">
                        <div class="goal-fill blue" style="width: {{ $availablePct }}%;"></div>
                    </div>
                </div>

                <div class="goal-item">
                    <div class="goal-top">
                        <span>Booking Terselesaikan</span>
                        <strong>{{ $approvedBookings }} booking</strong>
                    </div>
                    <div class="goal-track">
                        <div class="goal-fill amber" style="width: {{ $approvedBookings > 0 ? 100 : 0 }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel booking & keluhan terbaru --}}
    <div class="bottom-grid">

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Booking Terbaru</h3>
                    <p>Pengajuan booking terakhir dari customer</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="table-link">Lihat Semua</a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->name }}</strong>
                                    <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">
                                        {{ $booking->booking_code }}
                                    </div>
                                </td>
                                <td>Kamar {{ $booking->room->room_number ?? '-' }}</td>
                                <td>
                                    @if ($booking->payment_amount)
                                        Rp {{ number_format((float) $booking->payment_amount, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $booking->status }}">
                                        {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-row">Belum ada booking.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Pengaduan Terbaru</h3>
                    <p>Keluhan terakhir dari customer</p>
                </div>
                <a href="{{ route('admin.complaints.index') }}" class="table-link">Lihat Semua</a>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Kamar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentComplaints as $complaint)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ $complaint->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td>{{ $complaint->name }}</td>
                                <td>Kamar {{ $complaint->room->room_number ?? '-' }}</td>
                                <td>
                                    <span class="badge {{ $complaint->status }}">
                                        {{ $complaintLabels[$complaint->status] ?? ucfirst($complaint->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-row">Belum ada pengaduan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
