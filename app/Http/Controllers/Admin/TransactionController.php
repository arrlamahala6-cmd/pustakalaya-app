<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Carbon\Carbon;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'book'])
            ->latest()
            ->paginate(15);

        return view('admin.transactions.index', compact('transactions'));
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $tanggalKembali = Carbon::now();
        $tanggalPinjam = Carbon::parse($transaction->tanggal_pinjam);
        $selisihHari = $tanggalPinjam->diffInDays($tanggalKembali);

        $denda = 0;
        if ($selisihHari > 7) {
            $denda = ($selisihHari - 7) * 1000;
        }

        $transaction->update([
            'tanggal_kembali' => $tanggalKembali,
            'status' => 'dikembalikan',
            'denda' => $denda,
        ]);

        $transaction->book->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan.' . ($denda > 0 ? " Denda: Rp " . number_format($denda, 0, ',', '.') : ''));
    }
}