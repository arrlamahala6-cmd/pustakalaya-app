<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun'    => 'required|integer|min:1900|max:' . date('Y'),
            'stok'     => 'required|integer|min:0',
            'cover'    => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:20480',
        ], [
            'judul.required'    => 'Judul buku wajib diisi.',
            'penulis.required'  => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun.required'    => 'Tahun wajib diisi.',
            'tahun.integer'     => 'Tahun harus berupa angka.',
            'tahun.min'         => 'Tahun minimal 1900.',
            'stok.required'     => 'Stok wajib diisi.',
            'stok.integer'      => 'Stok harus berupa angka.',
            'stok.min'          => 'Stok tidak boleh negatif.',
            'cover.image'       => 'Cover harus berupa gambar.',
            'cover.mimes'       => 'Format cover: JPEG, JPG, PNG, atau WebP.',
            'cover.max'         => 'Ukuran cover maksimal 2 MB.',
            'file_pdf.mimes'    => 'File buku harus berformat PDF.',
            'file_pdf.max'      => 'Ukuran PDF maksimal 20 MB.',
        ]);

        $data = $request->only(['judul', 'penulis', 'penerbit', 'tahun', 'stok']);

        // Upload cover
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Upload PDF
        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('books', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        $book->load('transactions.user');
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'penulis'  => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun'    => 'required|integer|min:1900|max:' . date('Y'),
            'stok'     => 'required|integer|min:0',
            'cover'    => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:20480',
        ], [
            'judul.required'    => 'Judul buku wajib diisi.',
            'penulis.required'  => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun.required'    => 'Tahun wajib diisi.',
            'tahun.integer'     => 'Tahun harus berupa angka.',
            'stok.required'     => 'Stok wajib diisi.',
            'stok.integer'      => 'Stok harus berupa angka.',
            'stok.min'          => 'Stok tidak boleh negatif.',
            'cover.image'       => 'Cover harus berupa gambar.',
            'cover.mimes'       => 'Format cover: JPEG, JPG, PNG, atau WebP.',
            'cover.max'         => 'Ukuran cover maksimal 2 MB.',
            'file_pdf.mimes'    => 'File buku harus berformat PDF.',
            'file_pdf.max'      => 'Ukuran PDF maksimal 20 MB.',
        ]);

        $data = $request->only(['judul', 'penulis', 'penerbit', 'tahun', 'stok']);

        // Ganti cover jika ada upload baru
        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Ganti PDF jika ada upload baru
        if ($request->hasFile('file_pdf')) {
            if ($book->file_pdf) {
                Storage::disk('public')->delete($book->file_pdf);
            }
            $data['file_pdf'] = $request->file('file_pdf')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->transactions()->where('status', 'dipinjam')->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena masih dipinjam.');
        }

        // Hapus file dari storage
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        if ($book->file_pdf) {
            Storage::disk('public')->delete($book->file_pdf);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}