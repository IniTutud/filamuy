<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuping Tutud - Audio Gear</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Syne for the main heavy text, Playfair Display for cursive accents, Inter for clean body text -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@1,500;1,600&family=Syne:wght@700;800&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'display': ['Syne', 'sans-serif'],
                        'cursive': ['Playfair Display', 'serif'],
                    },
                    colors: {
                        'brand-gray': '#EAEAEA',
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styles for specific positioning that Tailwind utilities might make too verbose */
        .hero-title {
            line-height: 0.85;
            letter-spacing: -0.05em;
        }

        .bg-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: rgba(0, 0, 0, 0.03);
            white-space: nowrap;
            z-index: -1;
            pointer-events: none;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            width: 1700px;

        }

        .bg-hero {
            position: absolute;
            top: 30%;
            left: 20%;
            transform: translate(-50%, -50%);
            color: rgba(0, 0, 0, 0.03);
            white-space: nowrap;
            z-index: -1;
            pointer-events: none;
            font-family: 'Playfair Display', serif;
            font-style: italic;
            width: 1000px;
        }

        .bottom-watermark {
            position: absolute;
            bottom: -5%;
            right: -10%;
            transform: rotate(-45deg);
            font-size: 12rem;
            color: rgba(0, 0, 0, 0.05);
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            z-index: -1;
            pointer-events: none;
            white-space: nowrap;
            line-height: 0.8;
        }

        /* Hide scrollbar for carousels to look cleaner like the design */
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-white text-black overflow-x-hidden relative min-h-screen flex flex-col">

    <!-- Top Navigation -->
    <nav class="w-full flex justify-end p-8 max-w-7xl mx-auto z-10 relative">
        <div class="space-x-8 font-medium text-sm">
            <a href="#" class="hover:text-gray-600 transition-colors">Login</a>
            <a href="#" class="hover:text-gray-600 transition-colors">MyCart</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative w-full flex flex-col items-center pt-10 pb-24 px-4">
        <!-- Faded background text -->
        <div class="bg-watermark font-cursive">
            <img src="{{ asset('assets/image/kinera_hero.png') }}" alt="Kinera">
        </div>

        <div class="text-center relative z-10">
            <div class="bg-hero">
                <img src="{{ asset('assets/image/hero_logo.png') }}" alt="Kinera Wyvern Earphones">
            </div>

            <!-- Hero Image and Cursive Text -->
            <div class="relative -mt-16 md:-mt-24 lg:-mt-32 flex flex-col items-center">
                <img src="{{ asset('assets/image/white.png') }}" alt="Kinera Wyvern Earphones"
                    class="w-[700px] object-contain drop-shadow-2xl z-20 pt-[300px]">
                <img src="{{ asset('assets/image/wyvern.png') }}" class="w-[300px] relative z-10 object-contain" alt="">
            </div>
        </div>

        <!-- Call to Action Buttons -->
        <div class="flex space-x-4 mt-4 z-10">
            <a href="#"
                class="bg-black text-white px-8 py-3 rounded-full text-sm font-semibold hover:bg-gray-800 transition-colors border border-black">
                Order Now
            </a>
            <a href="{{ route('products.index') }}"
                class="bg-white text-black px-8 py-3 rounded-full text-sm font-semibold hover:bg-gray-50 transition-colors border border-black">
                View Products
            </a>
        </div>
    </section>

    <!-- Main Content Container -->
    <main class="w-full max-w-6xl mx-auto px-6 pb-40 flex-grow relative z-10">

        <!-- Kinera Section -->
        <section class="mb-20">
            <div class="flex justify-between items-end mb-8">
                <img src="{{ asset('assets/image/kinera.png') }}" class="w-48" alt="Kinera">
                <!-- Carousel Controls -->
                <div class="flex space-x-2">
                    <button
                        class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>
                    <button
                        class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Product Grid/Flex -->
            <div class="flex hide-scrollbar space-x-6 pb-4">
    @forelse ($items as $item)
        <!-- Product Card -->
        <a href="{{ route('items.show', $item->slug) }}" class="flex-none w-[250px] hover:scale-[102%] transition-transform duration-500">
            <div class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                @if (!empty($item->images) && isset($item->images[0]))
                    {{-- Menampilkan foto pertama dari galeri (dari Storage Filament) --}}
                    <img src="{{ asset('storage/' . $item->images[0]) }}"
                         alt="{{ $item->name }}"
                         class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10">
                @else
                    {{-- Gambar Default jika belum upload foto --}}
                    <img src="{{ asset('assets/image/white.png') }}"
                         alt="{{ $item->name }}"
                         class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10">
                @endif
            </div>
            <div>
                {{-- Gabungan Brand + Nama Produk --}}
                <h4 class="font-bold text-sm line-clamp-1">{{ $item->brand }} {{ $item->name }}</h4>
                
                {{-- Format Angka ke Rupiah --}}
                <p class="text-xs text-gray-500 font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
            </div>
        </a>
    @empty
        {{-- Pesan jika belum ada data di database --}}
        <p class="text-sm text-gray-500 py-4">Belum ada produk yang tersedia.</p>
    @endforelse
</div>
        </section>

        <!-- TANGZU Section -->
        <section class="mb-20">
            <div class="flex justify-between items-end mb-8">
                <h3 class="font-display font-bold text-3xl md:text-4xl tracking-tight">TANGZU</h3>
                <!-- Carousel Controls -->
                <div class="flex space-x-2">
                    <button
                        class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                    </button>
                    <button
                        class="w-8 h-8 rounded-full border border-black flex items-center justify-center hover:bg-gray-100 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Product Grid/Flex -->
            <div class="flex  hide-scrollbar space-x-6 pb-4">

                <!-- Product Card 1 (Cable) -->
                <div class="flex-none w-[250px] h-[250px] hover:scale-[102%] transition-transform duration-500">
                    <div
                        class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                        <img src="{{ asset('assets/image/white.png') }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10 border-2">
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Kinera Wyvern Black</h4>
                        <p class="text-xs text-gray-500 font-medium">Rp.369.000</p>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="flex-none w-[250px] h-[250px] hover:scale-[102%] transition-transform duration-500">
                    <div
                        class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                        <img src="{{ asset('assets/image/white.png') }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10 border-2">
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Kinera Wyvern Black</h4>
                        <p class="text-xs text-gray-500 font-medium">Rp.369.000</p>
                    </div>
                </div>
                <!-- Product Card 3 (DAC) -->
                
            </div>

            </div>
        </section>

        <!-- KT's Signature Section -->
        <section class="mb-20">
            <div class="flex justify-between items-end mb-8">
                <h3 class="font-display font-bold text-3xl md:text-4xl tracking-tight">KT's signature</h3>
            </div>

            <!-- Product Grid/Flex -->
            <div class="flex  hide-scrollbar space-x-6 pb-4">

                <!-- Product Card 1 (Cable) -->
                <div class="flex-none w-[250px] h-[250px] hover:scale-[102%] transition-transform duration-500">
                    <div
                        class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                        <img src="{{ asset('assets/image/white.png') }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10 border-2">
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Kinera Wyvern Black</h4>
                        <p class="text-xs text-gray-500 font-medium">Rp.369.000</p>
                    </div>
                </div>

                <!-- Product Card 2 -->
                <div class="flex-none w-[250px] h-[250px] hover:scale-[102%] transition-transform duration-500">
                    <div
                        class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                        <img src="{{ asset('assets/image/white.png') }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10 border-2">
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Kinera Wyvern Black</h4>
                        <p class="text-xs text-gray-500 font-medium">Rp.369.000</p>
                    </div>
                </div>
                <!-- Product Card 3 (DAC) -->
                <div class="flex-none w-[250px] h-[250px] hover:scale-[102%] transition-transform duration-500">
                    <div
                        class="bg-[#F0F0F0] rounded-3xl p-0 mb-4 h-64 flex items-center justify-center group relative overflow-hidden">
                        <img src="{{ asset('assets/image/white.png') }}"
                            class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500 drop-shadow-xl relative z-10 border-2">
                    </div>
                    <div>
                        <h4 class="font-bold text-sm">Kinera Wyvern Black</h4>
                        <p class="text-xs text-gray-500 font-medium">Rp.369.000</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Bottom Right Watermark -->
    <div class="bottom-watermark">
        Kuping<br>Tutud
    </div>

</body>

</html>