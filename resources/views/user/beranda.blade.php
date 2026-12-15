<x-app-layout>
    <div class="pt-2 pb-6 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ============================================================= --}}
            {{-- BANNER UTAMA (CAROUSEL ALA TOKOPEDIA) --}}
            {{-- ============================================================= --}}
            <div class="mb-6 relative w-full rounded-2xl overflow-hidden shadow-sm group"
                 x-data="{ 
                    activeSlide: 0, 
                    slides: ['banner1.png', 'banner2.png', 'banner3.png'],
                    autoSlideInterval: null,
                    next() { 
                        this.activeSlide = this.activeSlide === this.slides.length - 1 ? 0 : this.activeSlide + 1; 
                    },
                    prev() { 
                        this.activeSlide = this.activeSlide === 0 ? this.slides.length - 1 : this.activeSlide - 1; 
                    },
                    startAutoSlide() {
                        this.autoSlideInterval = setInterval(() => { this.next() }, 3000); // Ganti slide tiap 3 detik
                    },
                    stopAutoSlide() {
                        clearInterval(this.autoSlideInterval);
                    }
                 }"
                 x-init="startAutoSlide()"
                 @mouseenter="stopAutoSlide()"
                 @mouseleave="startAutoSlide()">
                
                {{-- Container Gambar --}}
                <div class="relative w-full aspect-[21/6] sm:aspect-[21/6] md:aspect-[1194/353] bg-gray-100 flex overflow-hidden">
                    <template x-for="(slide, index) in slides" :key="index">
                        <img 
                            :src="'{{ asset('images/') }}/' + slide" 
                            class="absolute inset-0 w-full h-full object-cover transition-all duration-700 ease-in-out"
                            :class="{'opacity-100 translate-x-0': activeSlide === index, 'opacity-0 translate-x-full': activeSlide < index, 'opacity-0 -translate-x-full': activeSlide > index}"
                            alt="Banner Promosi Farmedia"
                        >
                    </template>
                </div>

                {{-- Tombol Navigasi Kiri --}}
                <button @click="prev()" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                {{-- Tombol Navigasi Kanan --}}
                <button @click="next()" 
                        class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2.5 rounded-full shadow-md opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                {{-- Indikator Titik (Dots) --}}
                <div class="absolute bottom-4 left-4 sm:bottom-6 sm:left-8 flex gap-2">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button @click="activeSlide = index" 
                                class="h-2 rounded-full transition-all duration-300"
                                :class="activeSlide === index ? 'w-6 bg-white' : 'w-2 bg-white/50 hover:bg-white/80'">
                        </button>
                    </template>
                </div>
            </div>
            {{-- ============================================================= --}}

            {{-- KATEGORI PRODUK (WARNA HIJAU KEMBALI) --}}
            @if($categories->isNotEmpty())
                <div class="mb-6 rounded-2xl shadow-sm border border-emerald-700 p-5 bg-gradient-to-r from-emerald-900 via-emerald-800 to-emerald-700 text-white">
                    <h4 class="text-sm font-bold text-emerald-100 tracking-wider mb-4 uppercase">
                        Kategori Pilihan
                    </h4>

                    @php
                        $categoryIcons = [
                            'Pupuk'          => 'pupuk.jpg',
                            'Alat Pertanian' => 'alatpertanian.jpg',
                            'Media Tanam'    => 'media-tanam.jpg',
                            'Bibit'          => 'ikon-bibit.jpg',
                            'Benih'          => 'ikon-benih.jpg',
                            'Obat Tanaman'   => 'obat-tanaman.png',
                        ];
                    @endphp

                    <div class="flex flex-wrap gap-4 sm:gap-6">
                        @foreach($categories as $category)
                            @php
                                $isActive = ($selectedCategory === $category);
                                $slug = \Illuminate\Support\Str::slug($category);
                                $iconFile = $categoryIcons[$category] ?? ($slug . '.png');
                            @endphp

                            <a href="{{ route('user.beranda', array_filter(['category' => $category, 'q' => $q])) }}"
                               class="group flex flex-col items-center justify-center text-center w-[72px] sm:w-[80px] transition-all duration-300
                                   {{ $isActive ? 'opacity-100' : 'opacity-80 hover:opacity-100' }}">

                                <div class="flex items-center justify-center w-[60px] h-[60px] sm:w-[70px] sm:h-[70px] mb-2 rounded-full transition-all duration-300
                                            {{ $isActive 
                                                ? 'bg-emerald-500 border-2 border-emerald-300 shadow-sm' 
                                                : 'bg-emerald-800/60 border border-emerald-600 group-hover:bg-emerald-700' }}">
                                    <img src="{{ asset('images/kategori/' . $iconFile) }}"
                                         alt="{{ $category }}"
                                         class="w-8 h-8 sm:w-10 sm:h-10 object-contain transition-transform duration-300 {{ $isActive ? 'scale-110' : 'group-hover:scale-110' }}"
                                         onerror="this.onerror=null;this.src='{{ asset('images/kategori/default.png') }}';">
                                </div>
                                <span class="text-[11px] sm:text-xs line-clamp-2 leading-tight {{ $isActive ? 'text-white font-bold' : 'text-emerald-50 font-medium' }}">
                                    {{ $category }}
                                </span>
                            </a>
                        @endforeach

                        @if($selectedCategory)
                            <a href="{{ route('user.beranda', ['q' => $q]) }}"
                               class="group flex flex-col items-center text-center w-[72px] sm:w-[80px] transition-all duration-300">
                                <div class="flex items-center justify-center w-[60px] h-[60px] sm:w-[70px] sm:h-[70px] mb-2 rounded-full bg-red-500/20 border border-red-400 group-hover:bg-red-500/40 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>
                                <span class="text-[11px] sm:text-xs font-semibold text-red-300 line-clamp-2 leading-tight">Hapus Filter</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- AREA IKLAN / PROMO --}}
            @if(isset($homeAds) && $homeAds->isNotEmpty() && empty($selectedCategory))
            <section class="mb-6">
                <div class="overflow-hidden rounded-2xl border border-emerald-700 bg-emerald-900/90 shadow-sm">
                    <div class="flex items-center justify-between bg-emerald-800 px-5 py-4 text-white border-b border-emerald-700">
                        <div>
                            <p class="text-[10px] font-bold tracking-[0.2em] text-emerald-300 mb-0.5">PILIHAN</p>
                            <h3 class="text-lg font-bold leading-tight">Promo Menarik Bulan Ini</h3>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-700 px-3 py-1 text-[10px] font-bold tracking-wider uppercase border border-emerald-600 shadow-inner">
                            Sponsor
                        </span>
                    </div>
                    <div class="p-4 bg-emerald-900/40">
                        <div class="flex gap-4 overflow-x-auto pb-4 pt-2 px-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden snap-x snap-mandatory">
                            @foreach($homeAds as $p)
                                <a href="{{ route('user.produk.show', $p->id) }}"
                                   class="snap-start min-w-[200px] max-w-[200px] sm:min-w-[220px] sm:max-w-[220px] rounded-xl border border-emerald-700 bg-emerald-900/90 text-white hover:shadow-lg hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col group">
                                    <div class="relative overflow-hidden aspect-square">
                                        @if($p->foto_produk)
                                            <img src="{{ asset('storage/' . $p->foto_produk) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $p->nama_produk }}">
                                        @else
                                            <div class="w-full h-full bg-emerald-800 flex items-center justify-center text-emerald-300">Tidak ada foto</div>
                                        @endif
                                        <div class="absolute left-2 top-2 inline-flex items-center rounded bg-orange-500/90 backdrop-blur px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-widest text-white shadow-sm">Ad</div>
                                    </div>
                                    <div class="p-3 flex flex-col flex-1 justify-between">
                                        <div>
                                            <div class="font-medium text-sm text-gray-100 line-clamp-2 leading-snug group-hover:text-emerald-300 transition-colors">
                                                {{ $p->nama_produk }}
                                            </div>
                                            @php
                                                $avg = round($p->reviews_avg_rating ?? 0, 1);
                                                $cnt = (int)($p->reviews_count ?? 0);
                                            @endphp
                                            @if($cnt > 0)
                                                <div class="mt-1.5 flex items-center gap-1 text-[10px] text-yellow-300">
                                                    ★ <span class="font-medium text-emerald-50 ml-0.5">{{ $avg }} <span class="text-emerald-200/70 font-normal">({{ $cnt }})</span></span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-3">
                                            <div class="font-bold text-orange-400 text-base">
                                                Rp{{ number_format($p->harga, 0, ',', '.') }}
                                            </div>
                                            <div class="mt-1 flex items-center gap-1 opacity-70">
                                                <span class="text-[10px] text-white/80 truncate">{{ $p->mitra->nama_toko ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
            @endif

            @if(isset($categoryAds) && $categoryAds->isNotEmpty() && !empty($selectedCategory))
            <section class="mb-6">
                <div class="overflow-hidden rounded-2xl border border-emerald-700 bg-emerald-900/90 shadow-sm">
                    <div class="flex items-center justify-between bg-emerald-800 px-5 py-4 text-white border-b border-emerald-700">
                        <div>
                            <p class="text-[11px] font-semibold tracking-[0.22em] text-emerald-300 mb-0.5">PILIHAN KATEGORI</p>
                            <h3 class="text-lg font-bold leading-tight">Sponsor: {{ $selectedCategory }}</h3>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-emerald-700 px-3 py-1 text-[10px] font-bold tracking-wider uppercase border border-emerald-600 shadow-inner">
                            Sponsor
                        </span>
                    </div>
                    <div class="p-4 bg-emerald-900/40">
                        <div class="flex gap-4 overflow-x-auto pb-4 pt-2 px-1 [-ms-overflow-style:none] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden snap-x snap-mandatory">
                            @foreach($categoryAds as $p)
                                <a href="{{ route('user.produk.show', $p->id) }}"
                                   class="snap-start min-w-[240px] sm:min-w-[260px] max-w-[260px] rounded-2xl border border-emerald-700 bg-emerald-900/90 text-white hover:shadow-md transition overflow-hidden flex flex-col group">
                                    <div class="relative overflow-hidden aspect-square">
                                        @if($p->foto_produk)
                                            <img src="{{ asset('storage/' . $p->foto_produk) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" alt="{{ $p->nama_produk }}">
                                        @else
                                            <div class="w-full h-full bg-emerald-800 flex items-center justify-center text-emerald-300">Tidak ada foto</div>
                                        @endif
                                        <div class="absolute left-2 top-2 inline-flex items-center rounded bg-orange-500/90 backdrop-blur px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-widest text-white shadow-sm">Ad</div>
                                    </div>
                                    <div class="p-3 flex flex-col flex-1 justify-between">
                                        <div>
                                            <div class="font-medium text-sm text-gray-100 line-clamp-2 leading-snug group-hover:text-emerald-300 transition-colors">
                                                {{ $p->nama_produk }}
                                            </div>
                                            @php
                                                $avg = round($p->reviews_avg_rating ?? 0, 1);
                                                $cnt = (int)($p->reviews_count ?? 0);
                                            @endphp
                                            @if($cnt > 0)
                                                <div class="mt-1.5 flex items-center gap-1 text-[10px] text-yellow-300">
                                                    ★ <span class="font-medium text-emerald-50 ml-0.5">{{ $avg }} <span class="text-emerald-200/70 font-normal">({{ $cnt }})</span></span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="mt-3">
                                            <div class="font-bold text-orange-400 text-base">
                                                Rp{{ number_format($p->harga, 0, ',', '.') }}
                                            </div>
                                            <div class="mt-1 flex items-center gap-1 opacity-70">
                                                <span class="text-[10px] text-white/80 truncate">{{ $p->mitra->nama_toko ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
            @endif

            {{-- WADAH PRODUK --}}
            <div id="product-grid-container" class="transition-opacity duration-300">
                @if($q || $selectedCategory)
                <div class="mb-4 flex items-center gap-2 text-gray-600">
                    <span class="font-medium text-lg">
                        {{ $q ? 'Hasil pencarian untuk "' . $q . '"' : 'Menampilkan kategori: ' . $selectedCategory }}
                    </span>
                    <span class="text-sm bg-gray-200 px-2 py-0.5 rounded-full">{{ $products->total() }} produk</span>
                </div>
                @endif

                @if($products->isEmpty())
                    <div class="bg-white shadow-sm rounded-2xl p-12 mt-4 text-center border border-gray-100 flex flex-col items-center justify-center min-h-[300px]">
                        <div class="bg-gray-50 p-6 rounded-full mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-gray-800 mb-2">Tidak menemukan produk</h4>
                        <p class="text-gray-500">Coba gunakan kata kunci lain atau hapus filter kategori.</p>
                    </div>
                @else
                    {{-- GRID PRODUK (KEMBALI KE TEMA HIJAU FARMEDIA) --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4 md:gap-5">
                        @foreach($products as $product)
                            <div class="group relative rounded-2xl bg-emerald-900/90 border border-emerald-700 text-white shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col h-full">

                                <form action="{{ route('cart.add', $product->id) }}" method="POST"
                                      class="absolute top-2 right-2 sm:top-3 sm:right-3 z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    @csrf
                                    <button type="submit" class="p-2 sm:p-2.5 bg-white/90 backdrop-blur-sm text-emerald-700 rounded-full shadow-md hover:bg-orange-500 hover:text-white transition-all transform hover:scale-110 border border-emerald-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-8-4h4" /></svg>
                                    </button>
                                </form>

                                <a href="{{ route('user.produk.show', $product->id) }}" class="block overflow-hidden bg-emerald-800 relative aspect-square">
                                    @if($product->foto_produk)
                                        <img src="{{ asset('storage/' . $product->foto_produk) }}"
                                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                                             alt="{{ $product->nama_produk }}"
                                             onerror="this.onerror=null; this.outerHTML='<div class=\'w-full h-full flex flex-col items-center justify-center text-emerald-300 bg-emerald-800\'><svg class=\'h-10 w-10 sm:h-12 sm:w-12 mb-2\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z\'/></svg><span class=\'text-[10px] uppercase font-semibold tracking-wider\'>No Image</span></div>';">
                                    @else
                                        <div class="w-full h-full flex flex-col items-center justify-center text-emerald-300 bg-emerald-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 sm:h-12 sm:w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            <span class="text-[10px] uppercase font-semibold tracking-wider">No Image</span>
                                        </div>
                                    @endif
                                </a>

                                <div class="p-3 sm:p-4 flex flex-col flex-1 justify-between">
                                    <div class="mb-2">
                                        <a href="{{ route('user.produk.show', $product->id) }}" class="block">
                                            <h4 class="font-medium text-xs sm:text-sm text-gray-100 line-clamp-2 leading-snug group-hover:text-emerald-300 transition-colors min-h-[2.5rem] sm:min-h-[2.75rem]">
                                                {{ $product->nama_produk }}
                                            </h4>
                                        </a>
                                        @php
                                            $avg   = round($product->reviews_avg_rating ?? 0, 1);
                                            $count = $product->reviews_count;
                                        @endphp
                                        @if($count > 0)
                                            <div class="mt-1 flex items-center gap-1 text-[10px] sm:text-[11px] text-yellow-300">
                                                ★ <span class="font-medium text-emerald-50 ml-0.5">{{ $avg }} <span class="text-emerald-200/70 font-normal">({{ $count }})</span></span>
                                            </div>
                                        @else
                                            <div class="mt-1 h-[16px]"></div>
                                        @endif
                                    </div>

                                    <div class="mt-auto">
                                        <a href="{{ route('user.produk.show', $product->id) }}" class="block">
                                            <div class="font-bold text-orange-400 text-sm sm:text-base mb-2 sm:mb-3">
                                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                                            </div>
                                        </a>
                                        <div class="pt-2 sm:pt-3 border-t border-emerald-700/50 flex items-center justify-between">
                                            <div class="flex items-center gap-1 opacity-80 transition-opacity min-w-0">
                                                <span class="text-[9px] sm:text-[11px] text-white/80 truncate" title="{{ $product->mitra->nama_toko ?? 'Toko Tidak Tersedia' }}">
                                                    {{ $product->mitra->nama_toko ?? 'Toko' }}
                                                </span>
                                            </div>
                                            <span class="text-[9px] sm:text-[10px] bg-emerald-800 text-emerald-100 px-1.5 sm:px-2 py-0.5 rounded font-medium shrink-0 ml-1">
                                                Sisa {{ $product->stok }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 mb-4">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

<style>
    html { scroll-behavior: smooth; }
    #product-grid-container .grid > div.relative {
        display: flex; flex-direction: column; height: 100%; transition: transform 0.3s ease, box-shadow 0.3s ease; will-change: transform;
    }
    #product-grid-container .grid > div.relative:hover {
        transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -2px rgba(0, 0, 0, 0.2);
    }
    #product-grid-container .grid > div.relative > div.p-3 {
        display: flex; flex-direction: column; flex-grow: 1; 
    }
    #product-grid-container .grid > div.relative > div.p-3 > a.flex-1 {
        display: flex; flex-direction: column; flex-grow: 1;
    }
    #product-grid-container .grid > div.relative > div.p-3 > a.flex-1 > div.font-bold {
        margin-top: auto; 
    }
    #product-grid-container .grid > div.relative h4.line-clamp-2 {
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; white-space: normal; line-height: 1.25rem; max-height: 2.5rem; 
    }
</style>