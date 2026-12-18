<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Admin Lestari Kost</title>

    <style>
        :root {
            --sidebar: #0f172a;
            --sidebar-hover: #1e293b;
            --accent: #16a34a;
            --accent-dark: #15803d;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .admin-shell {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 255px;
            flex-shrink: 0;
            background: var(--sidebar);
            color: #cbd5e1;
            padding: 22px 15px 18px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 2px 8px 18px;
            border-bottom: 1px solid #1e293b;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 10px;
            padding: 4px;
            flex-shrink: 0;
        }

        .brand strong {
            display: block;
            color: #ffffff;
            font-size: 16px;
            letter-spacing: .01em;
        }

        .brand span {
            display: block;
            color: #94a3b8;
            font-size: 11px;
            margin-top: 2px;
        }

        .sidebar-label {
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
            margin: 20px 11px 9px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            color: #cbd5e1;
            transition: .18s;
        }

        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: #ffffff;
        }

        .sidebar-link.active {
            background: var(--accent);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(22, 163, 74, .25);
        }

        .sidebar-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            stroke: currentColor;
        }

        .sidebar-badge {
            margin-left: auto;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #1e293b;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 4px 12px;
        }

        .sidebar-user strong {
            display: block;
            color: #e2e8f0;
            font-size: 13px;
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sidebar-user span {
            display: block;
            color: #64748b;
            font-size: 10.5px;
            max-width: 145px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .logout-btn {
            width: 100%;
            padding: 9px 12px;
            border-radius: 9px;
            border: 1px solid #334155;
            background: transparent;
            color: #cbd5e1;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .logout-btn:hover {
            background: #7f1d1d;
            border-color: #7f1d1d;
            color: #ffffff;
        }

        .admin-main {
            flex: 1;
            min-width: 0;
        }

        .admin-topbar {
            min-height: 72px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 12px 28px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar-title h1 {
            margin: 0;
            font-size: 21px;
            color: #0f172a;
        }

        .topbar-title p {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 12.5px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #475569;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 14px;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .avatar-link {
            cursor: pointer;
            transition: .18s;
        }

        .avatar-link:hover {
            box-shadow: 0 0 0 3px #bbf7d0;
            transform: translateY(-1px);
        }

        .sidebar-user {
            transition: background .18s;
        }

        a.sidebar-user {
            border-radius: 10px;
            padding: 6px 6px 12px;
        }

        a.sidebar-user:hover {
            background: #1e293b;
        }

        .sidebar-user img.sidebar-avatar {
            object-fit: cover;
        }

        .avatar-sm {
            width: 34px;
            height: 34px;
            background: #1e293b;
            color: #4ade80;
            font-size: 13px;
        }

        .sidebar-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            background: #1e293b;
            border: 1px solid #334155;
        }

        .admin-content {
            max-width: 1500px;
            margin: 0 auto;
            padding: 24px 28px 48px;
        }

        .page-alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .page-alert.success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .page-alert.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .card-head {
            padding: 18px 20px 14px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .card-head h3 {
            margin: 0;
            font-size: 15.5px;
            color: #0f172a;
        }

        .card-head p {
            margin: 4px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge.pending { background: #fef3c7; color: #92400e; }
        .badge.approved { background: #dcfce7; color: #166534; }
        .badge.rejected { background: #fee2e2; color: #991b1b; }
        .badge.completed { background: #dbeafe; color: #1e40af; }
        .badge.new { background: #fee2e2; color: #b91c1c; }
        .badge.processing { background: #fef3c7; color: #b45309; }
        .badge.resolved { background: #dcfce7; color: #15803d; }

        .table-wrap {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table th {
            text-align: left;
            padding: 11px 18px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }

        .data-table td {
            padding: 13px 18px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover {
            background: #f8fafc;
        }

        @media (max-width: 900px) {
            .admin-shell {
                flex-direction: column;
            }

            .admin-sidebar {
                width: 100%;
                height: auto;
                position: static;
                padding: 16px;
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .sidebar-label {
                display: none;
            }

            .sidebar-footer {
                margin-top: 14px;
            }

            .admin-topbar {
                padding: 12px 18px;
            }

            .topbar-right span {
                display: none;
            }

            .admin-content {
                padding: 18px;
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    @php
        $pendingBookingsCount = \App\Models\Booking::where('status', 'pending')->count();
        $readyTenantsCount = \App\Models\Booking::where('status', 'approved')
            ->whereDoesntHave('tenant')
            ->count();
        $newComplaintsCount = \App\Models\Complaint::where('status', 'new')->count();
        $userInitial = strtoupper(substr(Auth::user()->name ?? 'A', 0, 1));
    @endphp

    <div class="admin-shell">

        <aside class="admin-sidebar">
            <a href="{{ route('dashboard') }}" class="brand">
                <img src="{{ asset('images/iconadmin.png') }}" alt="Lestari Kost" class="brand-logo">
                <div>
                    <strong>Lestari Kost</strong>
                    <span>Admin Panel</span>
                </div>
            </a>

            <div class="sidebar-label">Menu Utama</div>

            <nav class="sidebar-nav">
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.rooms.index') }}" class="sidebar-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M7 8h4M7 12h4M7 16h4M3 21h18"/></svg>
                    Kamar
                </a>

                <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                    Booking
                    @if ($pendingBookingsCount > 0)
                        <span class="sidebar-badge">{{ $pendingBookingsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.tenants.index') }}" class="sidebar-link {{ request()->routeIs('admin.tenants.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 11a3 3 0 1 0-1-5.8M17 20a5 5 0 0 0-3-4.6"/></svg>
                    Penghuni
                    @if ($readyTenantsCount > 0)
                        <span class="sidebar-badge">{{ $readyTenantsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.complaints.index') }}" class="sidebar-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M4 5h16v11H8l-4 4z"/><path d="M8 9h8M8 12h5"/></svg>
                    Pengaduan
                    @if ($newComplaintsCount > 0)
                        <span class="sidebar-badge">{{ $newComplaintsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.finance.index') }}" class="sidebar-link {{ request()->routeIs('admin.finance.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 7h18v12H3z"/><path d="M3 10h18M7 15h4M16 14h1"/></svg>
                    Pemasukan &amp; Pengeluaran
                </a>
            </nav>

            <div class="sidebar-label">Lainnya</div>

            <nav class="sidebar-nav">
                <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18"/></svg>
                    Lihat Website
                </a>

                <a href="{{ route('admin.profile.edit') }}" class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20a8 8 0 0 1 16 0"/></svg>
                    Profil Admin
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="{{ route('admin.profile.edit') }}" class="sidebar-user" title="Edit Profil Admin">
                    <img src="{{ Auth::user()->profilePhotoUrl() }}" alt="Foto profil {{ Auth::user()->name }}" class="sidebar-avatar">
                    <div>
                        <strong>{{ Auth::user()->name }}</strong>
                        <span>{{ Auth::user()->email }}</span>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}"
                      onsubmit="return confirm('Apakah Anda yakin ingin log out?');">
                    @csrf
                    <button type="submit" class="logout-btn">Log Out</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">

            <header class="admin-topbar">
                <div class="topbar-title">
                    <h1>@yield('page_title', 'Dashboard')</h1>
                    <p>@yield('page_subtitle', 'Selamat datang kembali, ' . (Auth::user()->name ?? 'Admin'))</p>
                </div>

                <div class="topbar-right">
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                    <a href="{{ route('admin.profile.edit') }}" class="avatar avatar-link" title="Edit Profil Admin">
                        @if (Auth::user()->profile_photo)
                            <img src="{{ Auth::user()->profilePhotoUrl() }}" alt="Foto profil {{ Auth::user()->name }}">
                        @else
                            {{ $userInitial }}
                        @endif
                    </a>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="page-alert success">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="page-alert error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>

        </div>
    </div>

    @yield('scripts')
</body>
</html>
