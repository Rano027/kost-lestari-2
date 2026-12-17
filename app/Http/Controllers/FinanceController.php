<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Expense;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    public function index()
    {
        $expenses = Expense::orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $validatedBookings = Booking::with('room')
            ->whereIn('status', ['approved', 'completed'])
            ->whereNotNull('payment_amount')
            ->orderByDesc('updated_at')
            ->get();

        $totalIncome = (float) $validatedBookings->sum('payment_amount');
        $totalExpense = (float) $expenses->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $transactions = collect();

        foreach ($validatedBookings as $booking) {
            $transactions->push([
                'type' => 'income',
                'title' => 'Pembayaran Booking - '.$booking->name,
                'description' => 'Kamar '.($booking->room->room_number ?? '-')
                    .' • '.$booking->payment_method_label
                    .' • '.$booking->booking_code,
                'amount' => (float) $booking->payment_amount,
                'date' => $booking->updated_at,
                'date_label' => $booking->updated_at->format('d/m/Y H:i'),
                'model' => $booking,
            ]);
        }

        foreach ($expenses as $expense) {
            $transactions->push([
                'type' => 'expense',
                'title' => $expense->title,
                'description' => $expense->notes ?: 'Pengeluaran operasional',
                'amount' => (float) $expense->amount,
                'date' => $expense->expense_date->endOfDay(),
                'date_label' => $expense->expense_date->format('d/m/Y'),
                'model' => $expense,
            ]);
        }

        $transactions = $transactions
            ->sortByDesc(function ($transaction) {
                return $transaction['date']->timestamp;
            })
            ->values();

        // Ringkasan 6 bulan terakhir untuk grafik
        $monthlyFinance = [];
        $maxFinance = 1;

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $income = (float) Booking::whereIn('status', ['approved', 'completed'])
                ->whereNotNull('payment_amount')
                ->whereBetween('updated_at', [$start, $end])
                ->sum('payment_amount');

            $expense = (float) Expense::whereBetween('expense_date', [
                $start->toDateString(),
                $end->toDateString(),
            ])->sum('amount');

            $monthlyFinance[] = [
                'label' => $month->translatedFormat('M'),
                'full_label' => $month->translatedFormat('F Y'),
                'income' => $income,
                'expense' => $expense,
            ];

            $maxFinance = max($maxFinance, $income, $expense);
        }

        return view('admin.finance.index', compact(
            'expenses',
            'validatedBookings',
            'totalIncome',
            'totalExpense',
            'balance',
            'transactions',
            'monthlyFinance',
            'maxFinance'
        ));
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'expense_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
        ], [
            'title.required' => 'Nama pengeluaran wajib diisi.',
            'amount.required' => 'Nominal pengeluaran wajib diisi.',
            'amount.numeric' => 'Nominal pengeluaran harus berupa angka.',
            'amount.min' => 'Nominal pengeluaran minimal Rp 1.',
            'expense_date.required' => 'Tanggal pengeluaran wajib diisi.',
            'expense_date.date' => 'Tanggal pengeluaran tidak valid.',
        ]);

        Expense::create([
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'expense_date' => $validated['expense_date'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function destroyExpense(Expense $expense)
    {
        $expense->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
