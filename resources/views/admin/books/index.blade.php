@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('page-title', 'Kelola Buku')

@section('content')
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">📖 Daftar Buku</h3>
            <p class="text-sm text-gray-400">Total: {{ $books->total() }} buku</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="px-5 py-2.5 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors shadow-md">
            + Tambah Buku
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Judul</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Penulis</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Penerbit</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tahun</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Stok</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($books as $i => $book)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $books->firstItem() + $i }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $book->judul }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $book->penulis }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $book->penerbit }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $book->tahun }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $book->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $book->stok }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.books.show', $book) }}" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-xs font-medium hover:bg-blue-100 transition-colors">Lihat</a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="px-3 py-1.5 bg-amber-50 text-amber-600 rounded-lg text-xs font-medium hover:bg-amber-100 transition-colors">Edit</a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100 transition-colors">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection