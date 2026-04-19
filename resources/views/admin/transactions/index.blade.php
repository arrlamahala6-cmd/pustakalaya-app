@extends('layouts.admin')

@section('title', 'Transaksi')
@section('page-title', 'Transaksi')

@section('content')
<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">📋 Semua Transaksi</h3>
        <p class="text-sm text-gray-400">Total: {{ $transactions->total() }} transaksi</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transactions as $i => $t)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $transactions->firstItem() + $i }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $t->user->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $t->book->judul ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $t->tanggal_pinjam->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $t->tanggal_kembali ? $t->tanggal_kembali->format('d M Y') : '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $t->status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                {{ ucfirst($t->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $t->denda > 0 ? 'Rp ' . number_format($t->denda, 0, ',', '.') : '-' }}</td>
                        <td class="px-6 py-4">
                            @if($t->status === 'dipinjam')
                                <form method="POST" action="{{ route('admin.transactions.return', $t) }}" onsubmit="return confirm('Konfirmasi pengembalian buku?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="px-4 py-2 bg-green-600 text-white rounded-xl text-xs font-medium hover:bg-green-700 transition-colors">
                                        ✅ Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400 text-xs">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-400">Belum ada transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
        <div class="p-6 border-t border-gray-100">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection