<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca: {{ $book->judul }} - Perpustakaan Digital</title>
    @vite(['resources/css/app.css'])
    <style>
        body { margin: 0; overflow: hidden; }
        #pdf-container { height: calc(100vh - 56px); }
    </style>
</head>
<body class="bg-gray-900 min-h-screen flex flex-col">

    {{-- TOP BAR --}}
    <div class="h-14 bg-gray-900 border-b border-gray-700 flex items-center justify-between px-4 shrink-0">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('user.books.show', $book->id) }}"
               class="flex items-center gap-1.5 text-gray-400 hover:text-white transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="text-sm hidden sm:block">Kembali</span>
            </a>
            <span class="text-gray-600">|</span>
            <div class="min-w-0">
                <p class="text-white text-sm font-semibold truncate">{{ $book->judul }}</p>
                <p class="text-gray-400 text-xs truncate">{{ $book->penulis }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            {{-- Kontrol halaman --}}
            <div class="hidden sm:flex items-center gap-2 bg-gray-800 rounded-lg px-3 py-1.5">
                <button onclick="changePage(-1)"
                        class="text-gray-400 hover:text-white transition-colors p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>
                <span class="text-gray-300 text-xs">
                    Hal <span id="current-page">1</span> / <span id="total-pages">-</span>
                </span>
                <button onclick="changePage(1)"
                        class="text-gray-400 hover:text-white transition-colors p-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            {{-- Zoom --}}
            <div class="hidden sm:flex items-center gap-1 bg-gray-800 rounded-lg px-3 py-1.5">
                <button onclick="changeZoom(-0.25)" class="text-gray-400 hover:text-white transition-colors text-lg leading-none">−</button>
                <span id="zoom-label" class="text-gray-300 text-xs w-10 text-center">100%</span>
                <button onclick="changeZoom(0.25)" class="text-gray-400 hover:text-white transition-colors text-lg leading-none">+</button>
            </div>

            {{-- Fullscreen --}}
            <button onclick="toggleFullscreen()"
                    class="p-2 bg-gray-800 rounded-lg text-gray-400 hover:text-white transition-colors"
                    title="Fullscreen">
                <svg id="icon-fullscreen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- PDF VIEWER --}}
    <div id="pdf-container" class="flex-1 overflow-auto bg-gray-800 flex flex-col items-center py-6 gap-6">
        <div id="loading-state" class="flex flex-col items-center justify-center h-64 text-gray-400">
            <div class="w-10 h-10 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin mb-4"></div>
            <p class="text-sm">Memuat buku...</p>
        </div>

        <div id="pdf-pages" class="flex flex-col items-center gap-6"></div>

        <div id="error-state" class="hidden flex-col items-center justify-center h-64 text-gray-400">
            <p class="text-4xl mb-3">⚠️</p>
            <p class="text-sm">Gagal memuat PDF. Silakan coba lagi.</p>
        </div>
    </div>

    {{-- Mobile page nav --}}
    <div class="sm:hidden h-12 bg-gray-900 border-t border-gray-700 flex items-center justify-center gap-6">
        <button onclick="changePage(-1)" class="text-gray-400 hover:text-white px-4 py-2">
            ← Prev
        </button>
        <span class="text-gray-400 text-sm">
            <span id="current-page-mob">1</span> / <span id="total-pages-mob">-</span>
        </span>
        <button onclick="changePage(1)" class="text-gray-400 hover:text-white px-4 py-2">
            Next →
        </button>
    </div>

    {{-- PDF.js CDN --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        // Setup PDF.js worker
        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const PDF_URL  = '{{ asset("storage/" . $book->file_pdf) }}';
        let pdfDoc     = null;
        let scale      = 1.5;
        let currentPage = 1;
        let totalPages  = 0;
        const renderedPages = new Set();

        async function loadPdf() {
            try {
                pdfDoc = await pdfjsLib.getDocument(PDF_URL).promise;
                totalPages = pdfDoc.numPages;

                document.getElementById('total-pages').textContent     = totalPages;
                document.getElementById('total-pages-mob').textContent = totalPages;
                document.getElementById('loading-state').classList.add('hidden');

                // Render halaman pertama langsung
                await renderPage(1);
                // Render sisanya di background
                for (let i = 2; i <= totalPages; i++) {
                    renderPage(i);
                }
            } catch (e) {
                console.error(e);
                document.getElementById('loading-state').classList.add('hidden');
                document.getElementById('error-state').classList.remove('hidden');
                document.getElementById('error-state').classList.add('flex');
            }
        }

        async function renderPage(num) {
            if (renderedPages.has(num)) return;
            renderedPages.add(num);

            const page     = await pdfDoc.getPage(num);
            const viewport = page.getViewport({ scale });

            const wrapper = document.createElement('div');
            wrapper.id    = `page-wrapper-${num}`;
            wrapper.style.cssText = `order:${num}; box-shadow:0 4px 24px rgba(0,0,0,0.5);`;

            const canvas  = document.createElement('canvas');
            canvas.width  = viewport.width;
            canvas.height = viewport.height;
            canvas.style.display = 'block';

            wrapper.appendChild(canvas);
            document.getElementById('pdf-pages').appendChild(wrapper);

            await page.render({ canvasContext: canvas.getContext('2d'), viewport }).promise;
        }

        function changePage(delta) {
            const next = currentPage + delta;
            if (next < 1 || next > totalPages) return;
            currentPage = next;
            updatePageIndicator();
            const el = document.getElementById(`page-wrapper-${currentPage}`);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function updatePageIndicator() {
            document.getElementById('current-page').textContent     = currentPage;
            document.getElementById('current-page-mob').textContent = currentPage;
        }

        function changeZoom(delta) {
            scale = Math.min(3, Math.max(0.5, scale + delta));
            document.getElementById('zoom-label').textContent = Math.round(scale / 1.5 * 100) + '%';
            // Re-render semua
            renderedPages.clear();
            document.getElementById('pdf-pages').innerHTML = '';
            if (pdfDoc) {
                for (let i = 1; i <= totalPages; i++) renderPage(i);
            }
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        }

        // Track halaman aktif saat scroll
        const container = document.getElementById('pdf-container');
        container.addEventListener('scroll', () => {
            for (let i = 1; i <= totalPages; i++) {
                const el = document.getElementById(`page-wrapper-${i}`);
                if (!el) continue;
                const rect = el.getBoundingClientRect();
                if (rect.top >= 0 && rect.top < window.innerHeight * 0.6) {
                    if (currentPage !== i) {
                        currentPage = i;
                        updatePageIndicator();
                    }
                    break;
                }
            }
        });

        loadPdf();
    </script>
</body>
</html>