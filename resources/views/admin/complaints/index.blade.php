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
        .cp-card-head { padding: 18px 22px; border-bottom: 1px solid #374151; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .cp-card-head h3 { color: #f9fafb; font-size: 17px; font-weight: 600; }
        .cp-live { display: inline-flex; align-items: center; gap: 8px; font-size: 12px; color: #9ca3af; white-space: nowrap; }
        .cp-live-dot { width: 8px; height: 8px; border-radius: 50%; background: #4ade80; box-shadow: 0 0 0 3px rgba(74, 222, 128, .2); animation: cp-pulse 1.5s infinite; }
        @keyframes cp-pulse { 0%, 100% { opacity: 1; } 50% { opacity: .35; } }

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
            <div class="cp-stat"><small>Total Pengaduan</small><strong id="stat-total">{{ $totalComplaints }}</strong></div>
            <div class="cp-stat red"><small>Baru</small><strong id="stat-new">{{ $newComplaints }}</strong></div>
            <div class="cp-stat amber"><small>Diproses</small><strong id="stat-processing">{{ $processingComplaints }}</strong></div>
            <div class="cp-stat green"><small>Selesai</small><strong id="stat-resolved">{{ $resolvedComplaints }}</strong></div>
        </div>

        <div class="cp-card">
            <div class="cp-card-head">
                <h3>Daftar Pengaduan Customer</h3>

                <div class="cp-live">
                    <span class="cp-live-dot"></span>
                    <span>Realtime &middot; <span id="live-clock">{{ now()->format('d/m/Y H:i:s') }} WIB</span></span>
                </div>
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

                    <tbody id="complaints-tbody">
                        @forelse ($complaints as $complaint)
                            <tr>
                                <td class="num">
                                    {{ $complaint->created_at->format('d/m/Y H:i:s') }}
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
                            <button type="submit" class="cp-btn process">Proses</button>
                        </form>
                    `;
                }

                if (complaint.status === 'processing') {
                    return `
                        <form action="${escapeHtml(complaint.update_url)}" method="POST">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="cp-btn resolve">Selesaikan</button>
                        </form>
                    `;
                }

                return '<span style="color: #9ca3af; font-size: 12px;">Sudah selesai</span>';
            }

            function renderBadge(status) {
                if (status === 'new') {
                    return '<span class="cp-badge new">Baru</span>';
                }

                if (status === 'processing') {
                    return '<span class="cp-badge processing">Diproses</span>';
                }

                return '<span class="cp-badge resolved">Selesai</span>';
            }

            function renderComplaints(data) {
                document.getElementById('stat-total').textContent = data.stats.total;
                document.getElementById('stat-new').textContent = data.stats.new;
                document.getElementById('stat-processing').textContent = data.stats.processing;
                document.getElementById('stat-resolved').textContent = data.stats.resolved;

                if (!data.complaints.length) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="7" class="cp-empty">
                                Belum ada pengaduan dari customer.
                            </td>
                        </tr>
                    `;
                    return;
                }

                tbody.innerHTML = data.complaints.map(function (complaint) {
                    return `
                        <tr>
                            <td class="num">${escapeHtml(complaint.created_at)}</td>
                            <td>${escapeHtml(complaint.name)}</td>
                            <td>${escapeHtml(complaint.phone)}</td>
                            <td>${escapeHtml(complaint.room)}</td>
                            <td class="cp-desc">${escapeHtml(complaint.description)}</td>
                            <td>${renderBadge(complaint.status)}</td>
                            <td class="col-action">
                                <div class="cp-actions">${renderAction(complaint)}</div>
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
</x-app-layout>
