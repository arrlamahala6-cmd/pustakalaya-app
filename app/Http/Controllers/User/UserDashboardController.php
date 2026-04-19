<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $books = Book::latest()->get();

        $activeLoans = Transaction::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->latest()
            ->get();

        $history = Transaction::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $totalDenda = Transaction::where('user_id', $user->id)->sum('denda');

        $stats = [
            'total_pinjam'    => Transaction::where('user_id', $user->id)->count(),
            'sedang_dipinjam' => $activeLoans->count(),
            'total_denda'     => $totalDenda,
        ];

        $profile = [
            'name'       => $user->name,
            'email'      => $user->email,
            'role'       => $user->role,
            'created_at' => $user->created_at->format('d M Y'),
        ];

        return view('user.dashboard', compact(
            'books',
            'activeLoans',
            'history',
            'stats',
            'profile'
        ));
    }

    public function borrow(Request $request, Book $book)
    {
        $user = auth()->user();

        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        $alreadyBorrowed = Transaction::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Anda sudah meminjam buku ini.');
        }

        Transaction::create([
            'user_id'       => $user->id,
            'book_id'       => $book->id,
            'tanggal_pinjam' => Carbon::now(),
            'status'        => 'dipinjam',
            'denda'         => 0,
        ]);

        $book->decrement('stok');

        return back()->with('success', 'Buku "' . $book->judul . '" berhasil dipinjam!');
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($transaction->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $tanggalKembali = Carbon::now();
        $tanggalPinjam  = Carbon::parse($transaction->tanggal_pinjam);
        $selisihHari    = $tanggalPinjam->diffInDays($tanggalKembali);

        $denda = 0;
        if ($selisihHari > 7) {
            $denda = ($selisihHari - 7) * 1000;
        }

        $transaction->update([
            'tanggal_kembali' => $tanggalKembali,
            'status'          => 'dikembalikan',
            'denda'           => $denda,
        ]);

        $transaction->book->increment('stok');

        $msg = 'Buku "' . $transaction->book->judul . '" berhasil dikembalikan!';
        if ($denda > 0) {
            $msg .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with('success', $msg);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:6|confirmed',
        ]);

        if (!\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Password lama tidak sesuai.');
        }

        auth()->user()->update([
            'password' => \Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }
}