@extends('layouts.admin')

@section('title', 'Tambah Penyewa')
@section('page_title', 'Tambah Penyewa')
@section('page_subtitle', 'Data penyewa dibuat berdasarkan booking yang telah disetujui.')

@section('styles')
    <style>
        .form-card {
            max-width: 820px;
        }

        .form-body {
            padding: 4px 20px 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
        }

        .form-control {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13px;
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
        }

        .form-control:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
        }

        .form-control:disabled {
            background: #f8fafc;
            color: #64748b;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-errors {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .form-errors ul {
            margin: 0;
            padding-left: 18px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #16a34a;
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            transition: .18s;
        }

        .btn-primary:hover {
            background: #15803d;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            background: #f1f5f9;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        @media (max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="card form-card">
        <div class="card-head">
            <div>
                <h3>Form Penyewa Baru</h3>
                <p>Booking {{ $booking->booking_code ?? '-' }} &middot; {{ $booking->name }}</p>
            </div>
        </div>

        <div class="form-body">
            @if ($errors->any())
                <div class="form-errors">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.tenants.store') }}" method="POST">
                @csrf

                <input type="hidden" name="name" value="{{ $booking->name }}">
                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                <input type="hidden" name="phone" value="{{ $booking->phone }}">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" class="form-control" value="{{ $booking->name }}" disabled>
                    </div>

                    <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" class="form-control" value="{{ $booking->phone }}" disabled>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Penghuni</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                        >
                        <small style="color: #64748b; font-size: 11.5px;">
                            Email ini akan digunakan penghuni untuk login ke website.
                        </small>
                    </div>

                    <div class="form-group">
                        <label>Kamar</label>
                        <select name="room_id" class="form-control" required>
                            @foreach ($rooms as $room)
                                <option
                                    value="{{ $room->id }}"
                                    {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}
                                >
                                    {{ $room->room_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    @php
                        $defaultMoveInDate = old('move_in_date', \Carbon\Carbon::parse($booking->move_in_date)->format('Y-m-d'));
                        $defaultMoveOutDate = \Carbon\Carbon::parse($defaultMoveInDate)
                            ->addMonthsNoOverflow((int) $booking->duration)
                            ->format('Y-m-d');
                    @endphp

                    <div class="form-group">
                        <label>Tanggal Masuk</label>
                        <input
                            type="date"
                            id="move_in_date"
                            name="move_in_date"
                            class="form-control"
                            value="{{ $defaultMoveInDate }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tanggal Keluar <span style="color: #94a3b8; font-weight: 500;">(otomatis sesuai durasi {{ $booking->duration }} bulan)</span></label>
                        <input
                            type="date"
                            id="move_out_date"
                            name="move_out_date"
                            class="form-control"
                            value="{{ old('move_out_date', $defaultMoveOutDate) }}"
                        >
                    </div>

                    <div class="form-group full">
                        <label>Catatan</label>
                        <textarea
                            name="notes"
                            class="form-control"
                            placeholder="Catatan tambahan jika diperlukan"
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Penyewa</button>
                    <a href="{{ route('admin.bookings.index') }}" class="btn-back">&larr; Kembali ke Data Booking</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            const durationMonths = {{ (int) $booking->duration }};
            const moveInInput = document.getElementById('move_in_date');
            const moveOutInput = document.getElementById('move_out_date');

            function addMonthsClamped(dateValue, months) {
                if (!dateValue) {
                    return '';
                }

                const parts = dateValue.split('-').map(Number);

                if (parts.length !== 3 || parts.some(isNaN)) {
                    return '';
                }

                const [year, month, day] = parts;
                const targetMonthIndex = (month - 1) + months;
                const targetYear = year + Math.floor(targetMonthIndex / 12);
                const targetMonth = ((targetMonthIndex % 12) + 12) % 12;
                const daysInTargetMonth = new Date(Date.UTC(targetYear, targetMonth + 1, 0)).getUTCDate();
                const targetDay = Math.min(day, daysInTargetMonth);

                const pad = function (value) {
                    return String(value).padStart(2, '0');
                };

                return targetYear + '-' + pad(targetMonth + 1) + '-' + pad(targetDay);
            }

            function syncMoveOutDate() {
                if (!moveInInput.value) {
                    return;
                }

                moveOutInput.value = addMonthsClamped(moveInInput.value, durationMonths);
            }

            moveInInput.addEventListener('change', syncMoveOutDate);
            moveInInput.addEventListener('input', syncMoveOutDate);
        })();
    </script>
@endsection
