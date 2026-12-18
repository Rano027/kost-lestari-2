<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Complaint;
use App\Models\Expense;
use App\Models\Room;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', 'occupied')->count();
        $availableRooms = Room::where('status', 'available')->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->count();

        $pendingBookings = Booking::where('status', 'pending')->count();
        $approvedBookings = Booking::whereIn('status', ['approved', 'completed'])->count();
        $newComplaints = Complaint::where('status', 'new')->count();

        $totalIncome = (float) Booking::whereIn('status', ['approved', 'completed'])
            ->whereNotNull('payment_amount')
            ->sum('payment_amount');

        $totalExpense = (float) Expense::sum('amount');
        $balance = $totalIncome - $totalExpense;

        $monthlyIncome = (float) Booking::whereIn('status', ['approved', 'completed'])
            ->whereNotNull('payment_amount')
            ->whereBetween('updated_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->sum('payment_amount');

        $monthlyExpense = (float) Expense::whereBetween('expense_date', [
            now()->startOfMonth()->toDateString(),
            now()->endOfMonth()->toDateString(),
        ])->sum('amount');

        $recentBookings = Booking::with('room')
            ->latest()
            ->take(5)
            ->get();

        $recentComplaints = Complaint::with('room')
            ->latest()
            ->take(5)
            ->get();

        // Data grafik 6 bulan terakhir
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

        // Transaksi terbaru gabungan untuk aktivitas dashboard
        $recentExpenses = Expense::orderByDesc('expense_date')->latest()->take(5)->get();
        $recentApprovedBookings = Booking::with('room')
            ->whereIn('status', ['approved', 'completed'])
            ->whereNotNull('payment_amount')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recentTransactions = collect();

        foreach ($recentApprovedBookings as $booking) {
            $recentTransactions->push([
                'type' => 'income',
                'title' => 'Pembayaran Booking - '.$booking->name,
                'subtitle' => 'Kamar '.($booking->room->room_number ?? '-').' • '.$booking->booking_code,
                'amount' => (float) $booking->payment_amount,
                'date' => $booking->updated_at,
            ]);
        }

        foreach ($recentExpenses as $expense) {
            $recentTransactions->push([
                'type' => 'expense',
                'title' => $expense->title,
                'subtitle' => $expense->notes ?: 'Pengeluaran',
                'amount' => (float) $expense->amount,
                'date' => $expense->expense_date->endOfDay(),
            ]);
        }

        $recentTransactions = $recentTransactions
            ->sortByDesc(fn ($transaction) => $transaction['date']->timestamp)
            ->take(5)
            ->values();

        return view('dashboard', compact(
            'totalRooms',
            'occupiedRooms',
            'availableRooms',
            'maintenanceRooms',
            'pendingBookings',
            'approvedBookings',
            'newComplaints',
            'totalIncome',
            'totalExpense',
            'balance',
            'monthlyIncome',
            'monthlyExpense',
            'recentBookings',
            'recentComplaints',
            'monthlyFinance',
            'maxFinance',
            'recentTransactions'
        ));
    }
}
