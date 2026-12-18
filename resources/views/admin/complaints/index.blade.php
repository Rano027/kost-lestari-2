@extends('layouts.admin')

@section('title', 'Data Pengaduan')
@section('page_title', 'Data Pengaduan')
@section('page_subtitle', 'Kelola pengaduan dan keluhan penghuni Lestari Kost.')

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

        .card-head-time {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            color: #64748b;
            white-space: nowrap;
        }

        .live-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .18);
            animation: live-pulse 1.5s infinite;
        }

        @keyframes live-pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: .35; }
        }

        .complaint-date {
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
        }

        .complaint-desc {
            max-width: 320px;
            white-space: pre-line;
            line-height: 1.5;
            color: #475569;
        }

        .col-action {
            text-align: right;
            white-space: nowrap;
        }

        .complaint-actions form {
            margin: 0;
        }

        .complaint-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            font-family: inherit;
        }

        .complaint-btn.process { background: #fef3c7; color: #b45309; }
        .complaint-btn.resolve { background: #dcfce7; color: #15803d; }
        .complaint-btn:hover { filter: brightness(.96); }

        .done-text {
            color: #94a3b8;
            font-size: 11.5px;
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
    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <small>Total Pengaduan</small>
                <strong id="stat-total">{{ $totalComplaints }}</strong>
            </div>
            <span class="stat-dot blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v11H8l-4 4z"/><path d="M8 9h8M8 12h5"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Baru</small>
                <strong id="stat-new" style="color: #dc2626;">{{ $newComplaints }}</strong>
            </div>
            <span class="stat-dot red">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Diproses</small>
                <strong id="stat-processing" style="color: #d97706;">{{ $processingComplaints }}</strong>
            </div>
            <span class="stat-dot amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
        </div>

        <div class="stat-card">
            <div>
                <small>Selesai</small>
                <strong id="stat-resolved" style="color: #15803d;">{{ $resolvedComplaints }}</strong>
            </div>
            <span class="stat-dot green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Daftar Pengaduan Customer</h3>
                <p>Keluhan terbaru dari penghuni Lestari Kost</p>
            </div>

            <div class="card-head-time">
                <span class="live-dot"></span>
                <span>Realtime &middot; <span id="live-clock">{{ now()->format('d/m/Y H:i:s') }} WIB</span></span>
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>No WhatsApp</th>
                        <th>Kamar</th>
                        <th>Isi Keluhan</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>

                <tbody id="complaints-tbody">
                    @forelse ($complaints as $complaint)
                        <tr>
                            <td class="complaint-date">
                                {{ $complaint->created_at->format('d/m/Y H:i:s') }}
                            </td>

                            <td><strong>{{ $complaint->name }}</strong></td>

                            <td>{{ $complaint->phone }}</td>

                            <td>{{ $complaint->room->room_number ?? '-' }}</td>

                            <td class="complaint-desc">{{ $complaint->description }}</td>

                            <td>
                                @if ($complaint->status === 'new')
                                    <span class="badge new">Baru</span>
                                @elseif ($complaint->status === 'processing')
                                    <span class="badge processing">Diproses</span>
                                @else
                                    <span class="badge resolved">Selesai</span>
                                @endif
                            </td>

                            <td class="col-action">
                                <div class="complaint-actions">
                                    @if ($complaint->status === 'new')
                                        <form action="{{ route('admin.complaints.updateStatus', $complaint->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="complaint-btn process">Proses</button>
                                        </form>
                                    @elseif ($complaint->status === 'processing')
                                        <form action="{{ route('admin.complaints.updateStatus', $complaint->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="resolved">
                                            <button type="submit" class="complaint-btn resolve">Selesaikan</button>
                                        </form>
                                    @else
                                        <span class="done-text">Sudah selesai</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">
                                Belum ada pengaduan dari customer.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            const realtimeUrl = @json(route('admin.complaints.realtime'));
            const csrfToken = @json(csrf_token());
            const tbody = document.getElementById('complaints-tbody');
            const liveClock = document.getElementById('live-clock');
            let isFetching = false;

            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function (char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;',
                    }[char];
                });
            }

            function updateClock() {
                const now = new Date();
                const text = now.toLocaleDateString('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                }) + ' ' + now.toLocaleTimeString('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                });

                liveClock.textContent = text.replace(/\./g, '/') + ' WIB';
            }

            function renderAction(complaint) {
                if (complaint.status === 'new') {
                    return `
                        <form action="${escapeHtml(complaint.update_url)}" method="POST">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="processing">
                            <button type="submit" class="complaint-btn process">Proses</button>
                        </form>
                    `;
                }

                if (complaint.status === 'processing') {
                    return `
                        <form action="${escapeHtml(complaint.update_url)}" method="POST">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="complaint-btn resolve">Selesaikan</button>
                        </form>
                    `;
                }

                return '<span class="done-text">Sudah selesai</span>';
            }

            function renderBadge(status) {
                if (status === 'new') {
                    return '<span class="badge new">Baru</span>';
                }

                if (status === 'processing') {
                    return '<span class="badge processing">Diproses</span>';
                }

                return '<span class="badge resolved">Selesai</span>';
            }

            function renderComplaints(data) {
                document.getElementById('stat-total').textContent = data.stats.total;
                document.getElementById('stat-new').textContent = data.stats.new;
                document.getElementById('stat-processing').textContent = data.stats.processing;
                document.getElementById('stat-resolved').textContent = data.stats.resolved;

                if (!data.complaints.length) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="empty-row">
                                Belum ada pengaduan dari customer.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = data.complaints.map(function (complaint) {
                    return `
                        <tr>
                            <td class="complaint-date">${escapeHtml(complaint.created_at)}</td>
                            <td><strong>${escapeHtml(complaint.name)}</strong></td>
                            <td>${escapeHtml(complaint.phone)}</td>
                            <td>${escapeHtml(complaint.room)}</td>
                            <td class="complaint-desc">${escapeHtml(complaint.description)}</td>
                            <td>${renderBadge(complaint.status)}</td>
                            <td class="col-action">
                                <div class="complaint-actions">${renderAction(complaint)}</div>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            function refreshComplaints() {
                if (isFetching) {
                    return;
                }

                isFetching = true;

                fetch(realtimeUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal memuat data pengaduan.');
                        }
                        return response.json();
                    })
                    .then(renderComplaints)
                    .catch(function () {
                        // Abaikan gangguan jaringan sementara, coba lagi pada interval berikutnya
                    })
                    .finally(function () {
                        isFetching = false;
                    });
            }

            updateClock();
            setInterval(updateClock, 1000);
            setInterval(refreshComplaints, 5000);
        })();
    </script>
@endsection
