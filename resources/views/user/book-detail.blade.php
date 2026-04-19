<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->judul }} - Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-50 min-h-screen">

    {{-- HEADER --}}
    <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2 text-gray-500 hover:text-indigo-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="text-sm font-medium">Kembali</span>
                    </a>
                    <span class="text-gray-200">|</span>
                    <span class="text-2xl">📚</span>
                    <h1 class="text-lg font-bold text-gray-800">Perpustakaan Digital</h1>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="hidden sm:block text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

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

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="md:flex">

                {{-- Cover --}}
                <div class="md:w-72 shrink-0 bg-gradient-to-br from-indigo-50 to-purple-100 flex items-center justify-center p-8">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}"
                             alt="{{ $book->judul }}"
                             class="w-full max-w-[200px] rounded-2xl shadow-2xl object-cover aspect-[3/4]">
                    @else
                        <div class="w-48 h-64 bg-white/60 rounded-2xl shadow flex flex-col items-center justify-center text-gray-300">
                            <svg class="w-20 h-20 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span class="text-xs">Tidak ada cover</span>
                        </div>
                    @endif
                </div>

                {{-- Info buku --}}
                <div class="flex-1 p-8">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $book->stok > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $book->stok > 0 ? '✅ Tersedia (' . $book->stok . ' stok)' : '❌ Stok Habis' }}
                        </span>
                        @if($book->file_pdf)
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-600">📄 Tersedia PDF</span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2 leading-tight">{{ $book->judul }}</h1>

                    <div class="space-y-2 mb-6">
                        <p class="text-gray-600 flex items-center gap-2">
                            <span class="text-lg">✍️</span>
                            <span><strong class="text-gray-700">Penulis:</strong> {{ $book->penulis }}</span>
                        </p>
                        <p class="text-gray-600 flex items-center gap-2">
                            <span class="text-lg">🏢</span>
                            <span><strong class="text-gray-700">Penerbit:</strong> {{ $book->penerbit }}</span>
                        </p>
                        <p class="text-gray-600 flex items-center gap-2">
                            <span class="text-lg">📅</span>
                            <span><strong class="text-gray-700">Tahun:</strong> {{ $book->tahun }}</span>
                        </p>
                    </div>

                    {{-- Deskripsi (jika ada) --}}
                    @if($book->deskripsi ?? false)
                        <div class="mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2">📝 Sinopsis</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $book->deskripsi }}</p>
                        </div>
                    @endif

                    {{-- TOMBOL AKSI --}}
                    <div class="flex flex-wrap gap-3">

                        {{-- Baca PDF — selalu bisa dilihat jika ada PDF --}}
                        @if($book->file_pdf)
                            <a href="{{ route('user.books.read', $book->id) }}"
                               class="flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all shadow-lg hover:shadow-indigo-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                Baca Buku
                            </a>
                        @endif

                        {{-- Pinjam --}}
                        @if($sudahDipinjam)
                            <span class="flex items-center gap-2 px-6 py-3 bg-amber-100 text-amber-700 rounded-xl font-semibold">
                                📖 Sedang Anda Pinjam
                            </span>
                        @elseif($book->stok > 0)
                            <form method="POST" action="{{ route('user.borrow', $book->id) }}">
                                @csrf
                                <button type="submit"
                                        class="flex items-center gap-2 px-6 py-3 bg-green-600 text-white rounded-xl font-semibold hover:bg-green-700 transition-colors shadow-lg hover:shadow-green-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Pinjam Buku
                                </button>
                            </form>
                        @else
                            <span class="flex items-center px-6 py-3 bg-gray-100 text-gray-400 rounded-xl font-semibold">
                                Stok Habis
                            </span>
                        @endif

                        <a href="{{ route('user.dashboard') }}"
                           class="flex items-center gap-2 px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                            ← Kembali
                        </a>
                    </div>

                </div>
            </div>
        </div>

    </main>
</body>
</html>