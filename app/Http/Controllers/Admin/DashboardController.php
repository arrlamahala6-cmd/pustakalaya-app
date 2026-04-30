<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_buku' => Book::count(),
            'total_user' => User::where('role', 'user')->count(),
            'total_transaksi' => Transaction::count(),
            'total_denda' => Transaction::sum('denda'),
            'buku_dipinjam' => Transaction::where('status', 'dipinjam')->count(),
            'buku_dikembalikan' => Transaction::where('status', 'dikembalikan')->count(),
        ];

        $monthly = Transaction::selectRaw('MONTH(tanggal_pinjam) as bulan, COUNT(*) as total')
            ->whereYear('tanggal_pinjam', now()->year)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->pluck('total', 'bulan')
            ->toArray();

        $chartData = [];
        $bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = [
                'bulan' => $bulanNames[$i - 1],
                'total' => $monthly[$i] ?? 0,
            ];
        }

        $recentTransactions = Transaction::with(['user', 'book'])
            ->latest()
            ->take(10)
            ->get();

        $topBooks = Book::withCount(['transactions' => function ($q) {
            $q->where('status', 'dipinjam');
        }])
            ->orderByDesc('transactions_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'chartData', 'recentTransactions', 'topBooks'));
    }
}