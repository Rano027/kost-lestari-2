@extends('layouts.admin')

@section('title', 'Pemasukan & Pengeluaran')
@section('page_title', 'Pemasukan & Pengeluaran')
@section('page_subtitle', 'Catatan keuangan Lestari Kost yang tersinkron dengan booking customer yang sudah tervalidasi.')

@section('styles')
    <style>
        .finance-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .finance-stat {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 19px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        }

        .finance-stat small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .finance-stat strong {
            display: block;
            font-size: 23px;
            color: #0f172a;
        }

        .finance-stat p {
            margin: 7px 0 0;
            font-size: 11.5px;
            color: #94a3b8;
        }

        .finance-stat.income {
            border-top: 3px solid #16a34a;
        }

        .finance-stat.expense {
            border-top: 3px solid #ef4444;
        }

        .finance-stat.balance {
            border-top: 3px solid #3b82f6;
        }

        .finance-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(300px, 1fr);
            gap: 18px;
            align-items: start;
        }

        .finance-form {
            padding: 4px 20px 20px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13.5px;
            font-family: inherit;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, .1);
        }

        .form-group textarea {
            min-height: 78px;
            resize: vertical;
        }

        .form-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 10px;
            background: #16a34a;
            color: #ffffff;
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .submit-btn:hover {
            background: #15803d;
        }

        .info-box {
            margin: 0 20px 20px;
            padding: 12px 14px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            color: #166534;
            font-size: 12px;
            line-height: 1.55;
        }

        .tx-title {
            font-weight: 700;
            color: #0f172a;
        }

        .tx-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 3px;
        }

        .tx-type {
            display: inline-flex;
            align-items: center;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        .tx-type.income {
            background: #dcfce7;
            color: #166534;
        }

        .tx-type.expense {
            background: #fee2e2;
            color: #991b1b;
        }

        .amount-income {
            color: #15803d;
            font-weight: 800;
            white-space: nowrap;
        }

        .amount-expense {
            color: #dc2626;
            font-weight: 800;
            white-space: nowrap;
        }

        .delete-btn {
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 7px;
            padding: 6px 9px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .delete-btn:hover {
            background: #fecaca;
        }

        .empty-row {
            text-align: center;
            color: #94a3b8;
            padding: 32px 18px !important;
        }

        @media (max-width: 1050px) {
            .finance-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 750px) {
            .finance-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('content')
    <div class="finance-stats">
        <div class="finance-stat income">
            <small>Total Pemasukan</small>
            <strong>Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong>
            <p>Otomatis dari {{ $validatedBookings->count() }} booking yang sudah tervalidasi admin.</p>
        </div>

        <div class="finance-stat expense">
            <small>Total Pengeluaran</small>
            <strong>Rp {{ number_format($totalExpense, 0, ',', '.') }}</strong>
            <p>Dari {{ $expenses->count() }} catatan pengeluaran.</p>
        </div>

        <div class="finance-stat balance">
            <small>Saldo Bersih</small>
            <strong>Rp {{ number_format($balance, 0, ',', '.') }}</strong>
            <p>Total pemasukan dikurangi total pengeluaran.</p>
        </div>
    </div>

    <div class="finance-grid">

        <div class="card">
            <div class="card-head">
                <div>
                    <h3>Riwayat Pemasukan &amp; Pengeluaran</h3>
                    <p>Pemasukan muncul otomatis setelah admin menyetujui booking customer.</p>
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td style="white-space: nowrap;">
                                    {{ $transaction['date_label'] }}
                                </td>

                                <td>
                                    @if ($transaction['type'] === 'income')
                                        <span class="tx-type income">Pemasukan</span>
                                    @else
                                        <span class="tx-type expense">Pengeluaran</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="tx-title">{{ $transaction['title'] }}</div>
                                    <div class="tx-sub">{{ $transaction['description'] }}</div>
                                </td>

                                <td>
                                    @if ($transaction['type'] === 'income')
                                        <span class="amount-income">
                                            + Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="amount-expense">
                                            - Rp {{ number_format($transaction['amount'], 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if ($transaction['type'] === 'expense')
                                        <form
                                            action="{{ route('admin.finance.expenses.destroy', $transaction['model']) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus pengeluaran ini?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn">Hapus</button>
                                        </form>
                                    @else
                                        <span style="color: #94a3b8; font-size: 11.5px;">Tersinkron</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-row">
                                    Belum ada transaksi pemasukan atau pengeluaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="card" style="margin-bottom: 16px;">
                <div class="card-head">
                    <div>
                        <h3>Tambah Pengeluaran</h3>
                        <p>Catat pengeluaran operasional kost</p>
                    </div>
                </div>

                <form action="{{ route('admin.finance.expenses.store') }}" method="POST" class="finance-form">
                    @csrf

                    <div class="form-group">
                        <label for="title">Nama Pengeluaran</label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Contoh: Bayar listrik"
                            required
                        >
                        @error('title')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="amount">Nominal (Rp)</label>
                        <input
                            type="number"
                            id="amount"
                            name="amount"
                            value="{{ old('amount') }}"
                            min="1"
                            step="1"
                            placeholder="Contoh: 250000"
                            required
                        >
                        @error('amount')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="expense_date">Tanggal Pengeluaran</label>
                        <input
                            type="date"
                            id="expense_date"
                            name="expense_date"
                            value="{{ old('expense_date', now()->toDateString()) }}"
                            required
                        >
                        @error('expense_date')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan</label>
                        <textarea
                            id="notes"
                            name="notes"
                            placeholder="Catatan tambahan jika ada"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="submit-btn">Simpan Pengeluaran</button>
                </form>
            </div>

            <div class="card">
                <div class="card-head">
                    <div>
                        <h3>Pemasukan Otomatis</h3>
                        <p>Sinkronisasi dengan booking customer</p>
                    </div>
                </div>

                <div class="info-box">
                    Pemasukan tercatat otomatis dari booking customer yang sudah
                    <strong>disetujui (approved)</strong> oleh admin. Nominal yang masuk
                    sesuai dengan nominal pembayaran booking dan metode pembayarannya
                    (GoPay, DANA, Transfer Bank, atau Tunai).
                </div>
            </div>
        </div>

    </div>
@endsection
