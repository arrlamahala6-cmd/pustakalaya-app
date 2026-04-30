@extends('layouts.admin')

@section('title', 'Detail Buku')
@section('page-title', 'Detail Buku')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h3 class="text-2xl font-bold text-gray-800">{{ $book->judul }}</h3>
                <p class="text-gray-500 mt-1">oleh {{ $book->penulis }}</p>
            </div>
            <a href="{{ route('admin.books.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-xl text-sm hover:bg-gray-200 transition-colors">← Kembali</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs text-gray-400 font-medium">Penerbit</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $book->penerbit }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs text-gray-400 font-medium">Tahun</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $book->tahun }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs text-gray-400 font-medium">Stok</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $book->stok }}</p>
            </div>
            <div class="p-4 bg-gray-50 rounded-xl">
                <p class="text-xs text-gray-400 font-medium">Total Dipinjam</p>
                <p class="font-semibold text-gray-800 mt-1">{{ $book->transactions->count() }}</p>
            </div>
        </div>
    </div>

    @if($book->transactions->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h4 class="font-bold text-gray-800">📋 Riwayat Peminjaman</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($book->transactions as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-medium text-gray-800">{{ $t->user->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $t->tanggal_pinjam->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $t->tanggal_kembali ? $t->tanggal_kembali->format('d M Y') : '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $t->status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                    {{ ucfirst($t->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $t->denda > 0 ? 'Rp ' . number_format($t->denda, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection