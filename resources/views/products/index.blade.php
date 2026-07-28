<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products — Kuping Tutup</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@1,500;1,600&family=Syne:wght@700;800&display=swap" rel="stylesheet">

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
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&display=swap');

        body {
            font-family: 'DM Sans', sans-serif;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>


<body class="bg-white text-black overflow-x-hidden">


    {{-- ================= BACKGROUND DECORATION ================= --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-32 top-[400px] rotate-[-15deg] text-[180px] font-bold leading-none text-gray-100 select-none">
            Kuping
        </div>

        <div class="absolute -right-64 bottom-[-100px] rotate-[-30deg] text-[200px] font-bold leading-none text-gray-100 select-none">
            Tutup
        </div>
    </div>


    {{-- ================= NAVBAR ================= --}}
    <header class="relative z-20 px-6 py-6 md:px-12">
        <nav class="mx-auto flex max-w-7xl items-center justify-between">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="text-4xl font-bold tracking-[-0.08em] md:text-5xl">
                Kuping
                <span class="block -mt-3">
                    Tutup
                </span>
            </a>

            {{-- Navigation --}}
            <div class="flex items-center gap-6 text-sm font-semibold md:gap-10">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'border-b-2 border-black pb-1' : 'transition-opacity hover:opacity-50' }}">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'border-b-2 border-black pb-1' : 'transition-opacity hover:opacity-50' }}">
                    Products
                </a>
                <a href="{{ url('/login') }}" class="transition-opacity hover:opacity-50">
                    Login
                </a>
                <a href="{{ url('/cart') }}" class="transition-opacity hover:opacity-50">
                    MyCart
                </a>
            </div>

        </nav>
    </header>


    {{-- ================= HERO ================= --}}
    <section class="mx-auto max-w-7xl px-6 pb-16 pt-16 md:px-12 md:pb-20 md:pt-24">
        <div class="max-w-4xl">
            <p class="serif text-xl italic text-gray-500 md:text-2xl">
                Explore our collection
            </p>

            <h1 class="mt-3 text-6xl font-bold leading-[0.85] tracking-[-0.08em] md:text-8xl">
                Find Your <br>
                <span class="text-gray-300">
                    Perfect Sound.
                </span>
            </h1>

            <p class="mt-8 max-w-xl text-sm leading-7 text-gray-500 md:text-base">
                Temukan koleksi IEM, kabel, DAC, dan audio accessories pilihan untuk melengkapi setup audio kamu.
            </p>
        </div>
    </section>


    {{-- ================= FILTER ================= --}}
    <section class="mx-auto max-w-7xl px-6 md:px-12">
        <div class="flex flex-col justify-between gap-6 border-y border-gray-200 py-5 md:flex-row md:items-center">

            {{-- Kategori Dinamis --}}
            <div class="flex flex-wrap gap-3">

                {{-- Tombol All Products --}}
                <a href="{{ route('products.index') }}"
                    class="rounded-full px-6 py-3 text-xs font-semibold transition {{ !$selectedCategory ? 'bg-black text-white' : 'border border-gray-300 hover:bg-black hover:text-white' }}">
                    All Products
                </a>

                {{-- Loop Kategori --}}
                @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                    class="rounded-full px-6 py-3 text-xs font-semibold transition {{ $selectedCategory === $category->slug ? 'bg-black text-white' : 'border border-gray-300 hover:bg-black hover:text-white' }}">
                    {{ $category->name }}
                </a>
                @endforeach

            </div>

            {{-- Dynamic Product Count --}}
            <p class="text-xs font-medium text-gray-400">
                {{ $products->total() }} Products
            </p>

        </div>
    </section>


    {{-- ================= PRODUCTS ================= --}}
    <main class="mx-auto max-w-7xl px-6 py-12 md:px-12 md:py-16">

        <div class="grid grid-cols-1 gap-x-6 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($products as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="group">

                <div class="relative aspect-square overflow-hidden rounded-[32px] bg-[#F0F0F0]">

                    {{-- Badge Best Seller (Dinamis jika is_bestseller = true) --}}
                    @if ($product->is_bestseller)
                    <span class="absolute left-5 top-5 z-20 rounded-full bg-black px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-white">
                        Best Seller
                    </span>
                    @endif

                    {{-- Gambar Produk Dinamis --}}
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="relative z-10 h-full w-full object-contain drop-shadow-xl transition-transform duration-500 group-hover:scale-110">

                </div>

                <div class="mt-5">
                    {{-- Brand / Sub-nama Dinamis --}}
                    <p class="serif text-sm italic text-gray-400">
                        {{ $product->brand ?? $product->category->name }}
                    </p>

                    {{-- Nama Produk Dinamis --}}
                    <h3 class="mt-1 text-base font-bold">
                        {{ $product->name }}
                    </h3>

                    {{-- Harga Format Rupiah Dinamis --}}
                    <p class="mt-1 text-sm font-medium text-gray-500">
                        Rp. {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

            </a>
            @empty
            <div class="col-span-full py-12 text-center text-gray-400">
                <p class="text-lg">Tidak ada produk ditemukan untuk kategori ini.</p>
            </div>
            @endforelse

        </div>

        {{-- Dynamic Pagination Links --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>

    </main>


    {{-- ================= FOOTER ================= --}}
    <footer class="border-t border-gray-200 px-6 py-10 md:px-12">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 md:flex-row">

            <div>
                <p class="text-2xl font-bold tracking-[-0.06em]">
                    Kuping Tutup
                </p>
                <p class="mt-2 text-sm text-gray-400">
                    Your daily audio companion.
                </p>
            </div>

            <div class="flex gap-6 text-sm font-medium">
                <a href="#" class="hover:opacity-50">Instagram</a>
                <a href="#" class="hover:opacity-50">TikTok</a>
                <a href="#" class="hover:opacity-50">Contact</a>
            </div>

        </div>
    </footer>

</body>

</html>