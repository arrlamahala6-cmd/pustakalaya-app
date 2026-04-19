@extends('layouts.admin')
@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6">✏️ Edit Buku</h3>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                @foreach($errors->all() as $error)
                    <p class="text-red-600 text-sm">⚠️ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-5">

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Buku <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $book->judul) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required>
                </div>

                {{-- Penulis --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penulis <span class="text-red-500">*</span></label>
                    <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required>
                </div>

                {{-- Penerbit --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Penerbit <span class="text-red-500">*</span></label>
                    <input type="text" name="penerbit" value="{{ old('penerbit', $book->penerbit) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required>
                </div>

                {{-- Tahun & Stok --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahun <span class="text-red-500">*</span></label>
                        <input type="number" name="tahun" value="{{ old('tahun', $book->tahun) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stok <span class="text-red-500">*</span></label>
                        <input type="number" name="stok" value="{{ old('stok', $book->stok) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition-all"
                               min="0" required>
                    </div>
                </div>

                {{-- Upload File --}}
                <div class="border-t border-gray-100 pt-5">
                    <p class="text-sm font-semibold text-gray-700 mb-4">📎 Upload File</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Cover --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Cover Buku
                                <span class="text-xs text-gray-400 font-normal">(kosongkan jika tidak diganti)</span>
                            </label>

                            {{-- Tampilkan cover saat ini --}}
                            @if($book->cover)
                                <div class="mb-2 flex items-center gap-3 p-2 bg-gray-50 border border-gray-200 rounded-lg">
                                    <img src="{{ $book->cover_url }}" alt="Cover saat ini"
                                         class="h-12 w-9 object-cover rounded">
                                    <p class="text-xs text-gray-500">Cover saat ini</p>
                                </div>
                            @endif

                            <label for="cover"
                                   class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:border-indigo-400 hover:bg-indigo-50 transition-all group">
                                <img id="cover-preview" src="#" alt="Preview"
                                     class="hidden w-full h-full object-contain rounded-xl p-1">
                                <div id="cover-placeholder" class="flex flex-col items-center py-3">
                                    <svg class="w-8 h-8 text-gray-400 group-hover:text-indigo-400 transition-colors mb-1"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <p class="text-xs text-gray-500 group-hover:text-indigo-500">Ganti cover</p>
                                </div>
                                <input id="cover" type="file" name="cover" accept="image/*" class="hidden"
                                       onchange="previewImage(this)">
                            </label>
                            @error('cover')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- PDF --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                File PDF Buku
                                <span class="text-xs text-gray-400 font-normal">(kosongkan jika tidak diganti)</span>
                            </label>

                            {{-- Tampilkan PDF saat ini --}}
                            @if($book->file_pdf)
                                <div class="mb-2 flex items-center gap-2 p-2 bg-red-50 border border-red-100 rounded-lg">
                                    <svg class="w-5 h-5 text-red-400 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                    </svg>
                                    <a href="{{ $book->file_pdf_url }}" target="_blank"
                                       class="text-xs text-red-600 hover:underline truncate">Lihat PDF saat ini</a>
                                </div>
                            @endif

                            <label for="file_pdf"
                                   class="flex flex-col items-center justify-center w-full h-36 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:border-red-400 hover:bg-red-50 transition-all group">
                                <div id="pdf-placeholder" class="flex flex-col items-center py-3">
                                    <svg class="w-8 h-8 text-gray-400 group-hover:text-red-400 transition-colors mb-1"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="text-xs text-gray-500 group-hover:text-red-500">Ganti PDF</p>
                                </div>
                                <div id="pdf-selected" class="hidden flex-col items-center py-3">
                                    <svg class="w-8 h-8 text-red-500 mb-1" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6z"/>
                                    </svg>
                                    <p id="pdf-name" class="text-xs text-red-600 font-medium text-center px-2 break-all"></p>
                                </div>
                                <input id="file_pdf" type="file" name="file_pdf" accept=".pdf" class="hidden"
                                       onchange="previewPdf(this)">
                            </label>
                            @error('file_pdf')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit"
                            class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition-colors shadow-md">
                        Perbarui Buku
                    </button>
                    <a href="{{ route('admin.books.index') }}"
                       class="px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                        Batal
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        const file = input.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('cover-preview');
            const placeholder = document.getElementById('cover-placeholder');
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    function previewPdf(input) {
        const file = input.files[0];
        if (!file) return;
        document.getElementById('pdf-name').textContent = file.name;
        document.getElementById('pdf-selected').classList.remove('hidden');
        document.getElementById('pdf-selected').classList.add('flex');
        document.getElementById('pdf-placeholder').classList.add('hidden');
    }
</script>
@endsection