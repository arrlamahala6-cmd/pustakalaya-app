@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@push('scripts')
<script>
    window.dashboardStats = @json($stats);
    window.chartData = @json($chartData);
</script>
@endpush

@section('content')
    <div id="admin-stats" class="mb-8"></div>
    <div id="admin-charts" class="mb-8"></div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🏆 Buku Terpopuler</h3>
            <div class="space-y-3">
                @forelse($topBooks as $i => $book)
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 bg-indigo-100 text-indigo-600 rounded-lg flex items-center justify-center font-bold text-sm">
                            {{ $i + 1 }}
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800 text-sm">{{ $book->judul }}</p>
                            <p class="text-xs text-gray-400">{{ $book->penulis }}</p>
                        </div>
                        <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg">
                            {{ $book->transactions_count }} pinjam
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🕐 Transaksi Terbaru</h3>
            <div class="space-y-3">
                @forelse($recentTransactions as $t)
                    <div class="flex items-center gap-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                        <div class="w-8 h-8 {{ $t->status === 'dipinjam' ? 'bg-amber-100 text-amber-600' : 'bg-green-100 text-green-600' }} rounded-lg flex items-center justify-center text-sm">
                            {{ $t->status === 'dipinjam' ? '📖' : '✅' }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-800 text-sm truncate">{{ $t->book->judul ?? '-' }}</p>
                            <p class="text-xs text-gray-400">{{ $t->user->name ?? '-' }} • {{ $t->tanggal_pinjam->format('d M Y') }}</p>
                        </div>
                        <span class="text-xs font-semibold px-2 py-1 rounded-lg {{ $t->status === 'dipinjam' ? 'bg-amber-50 text-amber-600' : 'bg-green-50 text-green-600' }}">
                            {{ ucfirst($t->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm text-center py-4">Belum ada transaksi.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection