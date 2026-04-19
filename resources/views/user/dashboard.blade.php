<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">📚</span>
                    <h1 class="text-lg font-bold text-gray-800">Perpustakaan Digital</h1>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden sm:block text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-2">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-2">
                <span>❌</span> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                @foreach($errors->all() as $error)
                    <p class="text-red-600 text-sm">⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- HEADING --}}
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}! 👋</h2>
            <p class="text-gray-500 mt-1">Kelola peminjaman buku Anda di sini.</p>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Pinjam</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['total_pinjam'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-xl">📚</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 to-amber-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Sedang Dipinjam</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['sedang_dipinjam'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-xl">📖</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 to-red-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Denda</p>
                        <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-xl">💰</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-green-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Dikembalikan</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $history->where('status', 'dikembalikan')->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">✅</div>
                </div>
            </div>
        </div>

        {{-- TABS --}}
        @php $tab = request('tab', 'books'); @endphp
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach([
                ['key' => 'books',   'label' => '📚 Daftar Buku',     'count' => $books->count()],
                ['key' => 'active',  'label' => '📖 Sedang Dipinjam', 'count' => $activeLoans->count()],
                ['key' => 'history', 'label' => '📋 Riwayat',         'count' => $history->count()],
                ['key' => 'fines',   'label' => '💰 Denda',           'count' => $history->where('denda', '>', 0)->count()],
                ['key' => 'profile', 'label' => '👤 Profil',          'count' => null],
            ] as $t)
                <a href="?tab={{ $t['key'] }}"
                   class="px-5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 {{ $tab === $t['key'] ? 'bg-indigo-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    {{ $t['label'] }}
                    @if($t['count'] !== null)
                        <span class="ml-1 opacity-75">({{ $t['count'] }})</span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- ===== TAB: DAFTAR BUKU ===== --}}
        @if($tab === 'books')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($books as $book)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300">
                        <div class="h-2 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-2">{{ $book->judul }}</h3>
                            <div class="space-y-1 mb-4">
                                <p class="text-sm text-gray-500">✍️ {{ $book->penulis }}</p>
                                <p class="text-sm text-gray-500">🏢 {{ $book->penerbit }}</p>
                                <p class="text-sm text-gray-500">📅 {{ $book->tahun }}</p>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-semibold px-3 py-1 rounded-full {{ $book->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    Stok: {{ $book->stok }}
                                </span>
                                @if($book->stok > 0)
                                    <form method="POST" action="{{ route('user.borrow', $book->id) }}">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-700 transition-colors shadow-md">
                                            📖 Pinjam
                                        </button>
                                    </form>
                                @else
                                    <span class="px-4 py-2 bg-gray-100 text-gray-400 rounded-xl text-sm font-medium">Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">📭</p>
                        <p>Tidak ada buku tersedia.</p>
                    </div>
                @endforelse
            </div>
        @endif

        {{-- ===== TAB: SEDANG DIPINJAM ===== --}}
        @if($tab === 'active')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @if($activeLoans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Batas Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($activeLoans as $loan)
                                    @php
                                        $batasKembali = \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays(7);
                                        $isLate = now()->gt($batasKembali);
                                        $hariTerlambat = $isLate ? now()->diffInDays($batasKembali) : 0;
                                        $sisaHari = !$isLate ? now()->diffInDays($batasKembali) : 0;
                                        $estimasiFine = $hariTerlambat * 1000;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-gray-800">{{ $loan->book->judul }}</p>
                                            <p class="text-xs text-gray-400">{{ $loan->book->penulis }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">
                                            {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <p class="{{ $isLate ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                                {{ $batasKembali->format('d M Y') }}
                                            </p>
                                            @if($isLate)
                                                <p class="text-xs text-red-500 mt-1">⚠️ Terlambat {{ $hariTerlambat }} hari (est. denda: Rp {{ number_format($estimasiFine, 0, ',', '.') }})</p>
                                            @else
                                                <p class="text-xs text-green-600 mt-1">✅ Sisa {{ $sisaHari }} hari</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $isLate ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $isLate ? 'Terlambat' : 'Dipinjam' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <form method="POST" action="{{ route('user.return', $loan->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">
                                                    ✅ Kembalikan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">✨</p>
                        <p>Tidak ada buku yang sedang dipinjam.</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: RIWAYAT ===== --}}
        @if($tab === 'history')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @if($history->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Durasi</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($history as $h)
                                    @php
                                        $durasi = '-';
                                        if ($h->tanggal_pinjam && $h->tanggal_kembali) {
                                            $durasi = \Carbon\Carbon::parse($h->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($h->tanggal_kembali)) . ' hari';
                                        }
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-gray-800">{{ $h->book->judul }}</p>
                                            <p class="text-xs text-gray-400">{{ $h->book->penulis }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_pinjam)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $h->tanggal_kembali ? \Carbon\Carbon::parse($h->tanggal_kembali)->format('d M Y') : '-' }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $durasi }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $h->status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $h->status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($h->denda > 0)
                                                <span class="text-red-600 font-semibold">Rp {{ number_format($h->denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">📭</p>
                        <p>Belum ada riwayat transaksi.</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: DENDA ===== --}}
        @if($tab === 'fines')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">💰 Ringkasan Denda</h3>
                        <p class="text-sm text-gray-500 mt-1">Denda Rp 1.000/hari setelah melewati batas 7 hari</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total Denda</p>
                        <p class="text-3xl font-bold text-red-600">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @php $dendaList = $history->where('denda', '>', 0); @endphp
                @if($dendaList->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Keterlambatan</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($dendaList as $h)
                                    @php
                                        $totalDays = \Carbon\Carbon::parse($h->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($h->tanggal_kembali));
                                        $lateDays = $totalDays > 7 ? $totalDays - 7 : 0;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-800">{{ $h->book->judul }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_pinjam)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_kembali)->format('d M Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">{{ $lateDays }} hari</span>
                                        </td>
                                        <td class="px-6 py-4 text-red-600 font-bold">Rp {{ number_format($h->denda, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">🎉</p>
                        <p>Tidak ada denda. Terima kasih sudah mengembalikan tepat waktu!</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: PROFIL ===== --}}
        @if($tab === 'profile')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">👤 Informasi Profil</h3>
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-2xl">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xl font-bold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold capitalize">{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Bergabung sejak</span>
                            <span class="text-sm font-semibold text-gray-800">{{ auth()->user()->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Total peminjaman</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $stats['total_pinjam'] }} buku</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Sedang dipinjam</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $stats['sedang_dipinjam'] }} buku</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Total denda</span>
                            <span class="text-sm font-semibold {{ $stats['total_denda'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    {{-- Edit Profil --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">✏️ Edit Profil</h3>
                        <form method="POST" action="{{ route('user.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                    <input type="text" name="name" value="{{ auth()->user()->name }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                </div>
                                <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors shadow-md">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Ubah Password --}}
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">🔒 Ubah Password</h3>
                        <form method="POST" action="{{ route('user.password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" name="password"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <button type="submit" class="w-full py-3 bg-slate-800 text-white rounded-xl font-medium hover:bg-slate-900 transition-colors shadow-md">
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <span class="text-2xl">📚</span>
                    <h1 class="text-lg font-bold text-gray-800">Perpustakaan Digital</h1>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="hidden sm:block text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 rounded-xl text-sm font-medium hover:bg-red-100 transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-2">
                <span>✅</span> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-center gap-2">
                <span>❌</span> {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                @foreach($errors->all() as $error)
                    <p class="text-red-600 text-sm">⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- HEADING --}}
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}! 👋</h2>
            <p class="text-gray-500 mt-1">Kelola peminjaman buku Anda di sini.</p>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Pinjam</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['total_pinjam'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-xl">📚</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-amber-500 to-amber-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Sedang Dipinjam</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $stats['sedang_dipinjam'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-xl">📖</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-red-500 to-red-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Total Denda</p>
                        <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</p>
                    </div>
                    <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-xl">💰</div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-green-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Dikembalikan</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $history->where('status', 'dikembalikan')->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center text-xl">✅</div>
                </div>
            </div>
        </div>

        {{-- TABS --}}
        @php $tab = request('tab', 'books'); @endphp
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach([
                ['key' => 'books',   'label' => '📚 Daftar Buku',     'count' => $books->count()],
                ['key' => 'active',  'label' => '📖 Sedang Dipinjam', 'count' => $activeLoans->count()],
                ['key' => 'history', 'label' => '📋 Riwayat',         'count' => $history->count()],
                ['key' => 'fines',   'label' => '💰 Denda',           'count' => $history->where('denda', '>', 0)->count()],
                ['key' => 'profile', 'label' => '👤 Profil',          'count' => null],
            ] as $t)
                <a href="?tab={{ $t['key'] }}"
                   class="px-5 py-2.5 rounded-xl font-medium text-sm transition-all duration-200 {{ $tab === $t['key'] ? 'bg-indigo-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-50 border border-gray-200' }}">
                    {{ $t['label'] }}
                    @if($t['count'] !== null)
                        <span class="ml-1 opacity-75">({{ $t['count'] }})</span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- ===== TAB: DAFTAR BUKU ===== --}}
        @if($tab === 'books')

            {{-- Search bar --}}
            <div class="mb-5">
                <input type="text" id="searchBuku" placeholder="🔍 Cari judul atau penulis..."
                       class="w-full sm:w-80 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-400 focus:border-transparent outline-none transition-all bg-white shadow-sm"
                       onkeyup="filterBuku()">
            </div>

            <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($books as $book)
                    @php
                        $sudahDipinjam = $activeLoans->where('book_id', $book->id)->count() > 0;
                    @endphp
                    <div class="book-card bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 flex flex-col"
                         data-judul="{{ strtolower($book->judul) }}" data-penulis="{{ strtolower($book->penulis) }}">

                        {{-- Cover --}}
                        <div class="relative h-48 bg-gradient-to-br from-indigo-50 to-purple-50 overflow-hidden">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}"
                                     alt="{{ $book->judul }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-300">
                                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                    <span class="text-xs">Tidak ada cover</span>
                                </div>
                            @endif

                            {{-- Badge stok --}}
                            <div class="absolute top-2 right-2">
                                <span class="px-2 py-1 rounded-lg text-xs font-bold shadow {{ $book->stok > 0 ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                    {{ $book->stok > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </div>

                            {{-- Badge PDF --}}
                            @if($book->file_pdf)
                                <div class="absolute top-2 left-2">
                                    <span class="px-2 py-1 rounded-lg text-xs font-bold bg-red-600 text-white shadow">PDF</span>
                                </div>
                            @endif
                        </div>

                        {{-- Info --}}
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="font-bold text-gray-800 text-sm leading-tight mb-1 line-clamp-2">{{ $book->judul }}</h3>
                            <p class="text-xs text-gray-500 mb-1">✍️ {{ $book->penulis }}</p>
                            <p class="text-xs text-gray-400 mb-3">🏢 {{ $book->penerbit }} · {{ $book->tahun }}</p>

                            {{-- Tombol aksi --}}
                            <div class="mt-auto space-y-2">

                                {{-- Tombol Lihat Detail --}}
                                <a href="{{ route('user.books.show', $book->id) }}"
                                   class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-xl text-xs font-medium hover:bg-gray-200 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Detail
                                </a>

                                {{-- Tombol Pinjam / Sudah Dipinjam / Habis --}}
                                @if($sudahDipinjam)
                                    <span class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-amber-100 text-amber-700 rounded-xl text-xs font-semibold">
                                        📖 Sedang Dipinjam
                                    </span>
                                @elseif($book->stok > 0)
                                    <form method="POST" action="{{ route('user.borrow', $book->id) }}">
                                        @csrf
                                        <button type="submit"
                                                class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-semibold hover:bg-indigo-700 transition-colors shadow-md">
                                            📥 Pinjam Buku
                                        </button>
                                    </form>
                                @else
                                    <span class="flex items-center justify-center w-full px-4 py-2 bg-gray-100 text-gray-400 rounded-xl text-xs font-semibold">
                                        Stok Habis
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">🔭</p>
                        <p>Tidak ada buku tersedia.</p>
                    </div>
                @endforelse
            </div>
        @endif

        {{-- ===== TAB: SEDANG DIPINJAM ===== --}}
        @if($tab === 'active')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @if($activeLoans->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Batas Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($activeLoans as $loan)
                                    @php
                                        $batasKembali   = \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays(7);
                                        $isLate         = now()->gt($batasKembali);
                                        $hariTerlambat  = $isLate ? now()->diffInDays($batasKembali) : 0;
                                        $sisaHari       = !$isLate ? now()->diffInDays($batasKembali) : 0;
                                        $estimasiFine   = $hariTerlambat * 1000;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-gray-800">{{ $loan->book->judul }}</p>
                                            <p class="text-xs text-gray-400">{{ $loan->book->penulis }}</p>
                                            {{-- Tombol Baca jika ada PDF --}}
                                            @if($loan->book->file_pdf)
                                                <a href="{{ route('user.books.read', $loan->book->id) }}"
                                                   class="inline-flex items-center gap-1 mt-1 text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                                                    📖 Baca Buku
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">
                                            {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-sm">
                                            <p class="{{ $isLate ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                                {{ $batasKembali->format('d M Y') }}
                                            </p>
                                            @if($isLate)
                                                <p class="text-xs text-red-500 mt-1">⚠️ Terlambat {{ $hariTerlambat }} hari (est. denda: Rp {{ number_format($estimasiFine, 0, ',', '.') }})</p>
                                            @else
                                                <p class="text-xs text-green-600 mt-1">✅ Sisa {{ $sisaHari }} hari</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $isLate ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                                {{ $isLate ? 'Terlambat' : 'Dipinjam' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <form method="POST" action="{{ route('user.return', $loan->id) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-xl text-sm font-medium hover:bg-green-700 transition-colors">
                                                    ✅ Kembalikan
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">✨</p>
                        <p>Tidak ada buku yang sedang dipinjam.</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: RIWAYAT ===== --}}
        @if($tab === 'history')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @if($history->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Durasi</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($history as $h)
                                    @php
                                        $durasi = '-';
                                        if ($h->tanggal_pinjam && $h->tanggal_kembali) {
                                            $durasi = \Carbon\Carbon::parse($h->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($h->tanggal_kembali)) . ' hari';
                                        }
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-medium text-gray-800">{{ $h->book->judul }}</p>
                                            <p class="text-xs text-gray-400">{{ $h->book->penulis }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_pinjam)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $h->tanggal_kembali ? \Carbon\Carbon::parse($h->tanggal_kembali)->format('d M Y') : '-' }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $durasi }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $h->status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }}">
                                                {{ $h->status === 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($h->denda > 0)
                                                <span class="text-red-600 font-semibold">Rp {{ number_format($h->denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">🔭</p>
                        <p>Belum ada riwayat transaksi.</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: DENDA ===== --}}
        @if($tab === 'fines')
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">💰 Ringkasan Denda</h3>
                        <p class="text-sm text-gray-500 mt-1">Denda Rp 1.000/hari setelah melewati batas 7 hari</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Total Denda</p>
                        <p class="text-3xl font-bold text-red-600">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                @php $dendaList = $history->where('denda', '>', 0); @endphp
                @if($dendaList->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Buku</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Keterlambatan</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Denda</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($dendaList as $h)
                                    @php
                                        $totalDays = \Carbon\Carbon::parse($h->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($h->tanggal_kembali));
                                        $lateDays  = $totalDays > 7 ? $totalDays - 7 : 0;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 font-medium text-gray-800">{{ $h->book->judul }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_pinjam)->format('d M Y') }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ \Carbon\Carbon::parse($h->tanggal_kembali)->format('d M Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">{{ $lateDays }} hari</span>
                                        </td>
                                        <td class="px-6 py-4 text-red-600 font-bold">Rp {{ number_format($h->denda, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12 text-gray-400">
                        <p class="text-4xl mb-3">🎉</p>
                        <p>Tidak ada denda. Terima kasih sudah mengembalikan tepat waktu!</p>
                    </div>
                @endif
            </div>
        @endif

        {{-- ===== TAB: PROFIL ===== --}}
        @if($tab === 'profile')
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-6">👤 Informasi Profil</h3>
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center text-indigo-600 font-bold text-2xl">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xl font-bold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                            <span class="inline-block mt-1 px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold capitalize">{{ auth()->user()->role }}</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Bergabung sejak</span>
                            <span class="text-sm font-semibold text-gray-800">{{ auth()->user()->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Total peminjaman</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $stats['total_pinjam'] }} buku</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Sedang dipinjam</span>
                            <span class="text-sm font-semibold text-gray-800">{{ $stats['sedang_dipinjam'] }} buku</span>
                        </div>
                        <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                            <span class="text-sm text-gray-500">Total denda</span>
                            <span class="text-sm font-semibold {{ $stats['total_denda'] > 0 ? 'text-red-600' : 'text-green-600' }}">
                                Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">✏️ Edit Profil</h3>
                        <form method="POST" action="{{ route('user.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                                    <input type="text" name="name" value="{{ auth()->user()->name }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required />
                                </div>
                                <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors shadow-md">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">🔒 Ubah Password</h3>
                        <form method="POST" action="{{ route('user.password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Lama</label>
                                    <input type="password" name="current_password"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                    <input type="password" name="password"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required minlength="6" />
                                </div>
                                <button type="submit" class="w-full py-3 bg-slate-800 text-white rounded-xl font-medium hover:bg-slate-900 transition-colors shadow-md">
                                    Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </main>

    <script>
        function filterBuku() {
            const q = document.getElementById('searchBuku').value.toLowerCase();
            document.querySelectorAll('.book-card').forEach(card => {
                const judul   = card.dataset.judul || '';
                const penulis = card.dataset.penulis || '';
                card.style.display = (judul.includes(q) || penulis.includes(q)) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
    </main>
</body>
</html>