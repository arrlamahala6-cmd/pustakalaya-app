<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;

class BookViewController extends Controller
{
    /**
     * Halaman detail buku — siapa saja bisa lihat
     */
    public function show(Book $book)
    {
        $sudahDipinjam = Transaction::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->where('status', 'dipinjam')
            ->exists();

        return view('user.book-detail', compact('book', 'sudahDipinjam'));
    }

    /**
     * Halaman baca PDF — siapa saja bisa baca (tanpa harus pinjam)
     */
    public function read(Book $book)
    {
        if (!$book->file_pdf) {
            return redirect()->route('user.books.show', $book->id)
                ->with('error', 'Buku ini tidak memiliki file PDF untuk dibaca.');
        }

        return view('user.book-read', compact('book'));
    }
}