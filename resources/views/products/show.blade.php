<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $item->name }} — Kuping Tutud</title>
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
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;1,600&display=swap');

        body {
            font-family: 'DM Sans', sans-serif;
        }

        .serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="bg-white text-black overflow-x-hidden">

    <!-- Decorative Background -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -left-40 top-32 rotate-[-15deg] text-[180px] font-bold leading-none text-gray-100 select-none">
            Kuping
        </div>
        <div class="absolute -right-56 bottom-[-50px] rotate-[-30deg] text-[190px] font-bold leading-none text-gray-200 select-none">
            Tutud
        </div>
    </div>


    <!-- ================= NAVBAR ================= -->
    <header class="relative z-20 py-6 md:px-12">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6">
            <a href="/" class="text-4xl font-bold tracking-[-0.08em] md:text-5xl">
                <img src="{{ asset('assets/image/hero_logo.png') }}" class="w-[150px] object-contain" alt="Kuping Tutud Logo">
            </a>

            <div class="flex items-center gap-6 text-sm font-semibold md:gap-10">
                <a href="/" class="transition-opacity hover:opacity-50">Home</a>
                <a href="/products" class="transition-opacity hover:opacity-50">Products</a>
                <a href="/login" class="transition-opacity hover:opacity-50">Login</a>
                <a href="/cart" class="transition-opacity hover:opacity-50">MyCart</a>
            </div>
        </nav>
    </header>


    <!-- ================= BREADCRUMB ================= -->
    <div class="mx-auto max-w-7xl px-6 pt-8 md:px-12">
        <div class="text-xs font-medium text-gray-400">
            <a href="/" class="hover:text-black">Home</a>
            <span class="mx-2">/</span>
            <a href="/products" class="hover:text-black">Products</a>
            <span class="mx-2">/</span>
            <span class="text-black">{{ $item->name }}</span>
        </div>
    </div>


    <!-- ================= PRODUCT DETAIL ================= -->
    <main class="mx-auto max-w-7xl px-6 py-12 md:px-12 md:py-20">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-2 lg:gap-20">

            <!-- ================= PRODUCT IMAGE & GALLERY ================= -->
            <div>
                <!-- Main Image -->
                <div class="relative flex aspect-square items-center justify-center overflow-hidden rounded-[40px] bg-[#eeeeee]">
                    @php
                        $mainImage = !empty($item->images) && isset($item->images[0]) 
                            ? asset('storage/' . $item->images[0]) 
                            : asset('assets/image/white.png');
                    @endphp
                    
                    <img id="main-image" 
                         src="{{ $mainImage }}" 
                         alt="{{ $item->name }}" 
                         class="relative z-10 w-[75%] max-h-[80%] object-contain drop-shadow-[0_25px_25px_rgba(0,0,0,0.15)] transition duration-500 hover:scale-105">
                </div>

                <!-- Thumbnail Gallery -->
                @if (!empty($item->images) && count($item->images) > 0)
                    <div class="mt-5 grid grid-cols-4 gap-4">
                        @foreach ($item->images as $index => $image)
                            <button type="button" 
                                    onclick="changeImage('{{ asset('storage/' . $image) }}')" 
                                    class="flex aspect-square items-center justify-center rounded-2xl bg-[#eeeeee] transition hover:bg-gray-200 focus:ring-2 focus:ring-black overflow-hidden p-2">
                                <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-contain">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>


            <!-- ================= PRODUCT INFORMATION ================= -->
            <div class="flex flex-col justify-center">

                <!-- Brand -->
                <p class="serif text-xl italic font-semibold text-gray-700">
                    {{ $item->brand }}
                </p>

                <!-- Product Name -->
                <h1 class="mt-2 text-4xl font-bold tracking-[-0.04em] md:text-6xl">
                    {{ $item->name }}
                </h1>

                <!-- Rating Placeholder -->
                <div class="mt-4 flex items-center gap-3">
                
                    <span class="text-sm text-gray-500">
                         Stock: {{ $item->stock }}
                    </span>
                </div>

                <!-- Price -->
                <div class="mt-6">
                    <p class="text-3xl font-bold">
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-sm text-gray-400">
                        Free shipping for orders over Rp500.000
                    </p>
                </div>

                <!-- Description -->
                <div class="mt-6 max-w-lg">
                    <p class="leading-7 text-gray-600">
                        {{ $item->description ?? 'Tidak ada deskripsi singkat produk.' }}
                    </p>
                </div>

                <div class="my-6 h-px w-full bg-gray-200"></div>

                <!-- Quantity -->
                <div>
                    <p class="mb-3 text-sm font-semibold">Quantity</p>
                    <div class="flex h-12 w-36 items-center justify-between rounded-full border border-gray-300 px-2">
                        <button type="button" onclick="decreaseQuantity()" class="flex h-9 w-9 items-center justify-center rounded-full transition hover:bg-gray-100">
                            −
                        </button>
                        <span id="quantity" class="font-semibold">1</span>
                        <button type="button" onclick="increaseQuantity()" class="flex h-9 w-9 items-center justify-center rounded-full transition hover:bg-gray-100">
                            +
                        </button>
                    </div>
                </div>

                <!-- Actions -->
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <button class="flex h-14 flex-1 items-center justify-center rounded-full bg-black px-8 text-sm font-semibold text-white transition hover:scale-[1.02] hover:bg-gray-800">
                        Add to MyCart
                    </button>
                    <button class="flex h-14 flex-1 items-center justify-center rounded-full border border-black px-8 text-sm font-semibold transition hover:bg-black hover:text-white">
                        Buy Now
                    </button>
                </div>

                <!-- Product Specifications Grid (Dynamic JSON) -->
                @if (!empty($item->specifications) && is_array($item->specifications))
                    <div class="mt-10 grid grid-cols-2 gap-4 border-y border-gray-200 py-6 sm:grid-cols-3">
                        @foreach ($item->specifications as $key => $value)
                            <div>
                                <p class="text-xs text-gray-400">{{ $key }}</p>
                                <p class="mt-1 text-sm font-semibold">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </main>


    <!-- ================= PRODUCT DESCRIPTION ================= -->
    <section class="mx-auto max-w-7xl px-6 pb-24 md:px-12">
        <div class="border-t border-gray-200 pt-16">
            <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
                <div>
                    <p class="serif text-2xl italic">Product</p>
                    <h2 class="mt-2 text-4xl font-bold tracking-tight">Details</h2>
                </div>

                <div class="md:col-span-2">
                    <p class="leading-8 text-gray-600">
                        {{ $item->description ?? 'Detail spesifikasi lengkap belum ditambahkan.' }}
                    </p>
                </div>
            </div>
        </div>
    </section>


    <!-- ================= FOOTER ================= -->
    <footer class="border-t border-gray-200 px-6 py-10 md:px-12">
        <div class="mx-auto flex max-w-7xl flex-col justify-between gap-6 md:flex-row">
            <div>
                <img src="{{ asset('assets/image/kt.png') }}" class="w-[90px] object-contain" alt="Kuping Tutud Logo">
                <p class="mt-2 text-sm text-gray-400">Your daily audio companion.</p>
            </div>

            <div class="flex gap-6 text-sm font-medium">
                <a href="#" class="hover:opacity-50">Instagram</a>
                <a href="#" class="hover:opacity-50">TikTok</a>
                <a href="#" class="hover:opacity-50">Contact</a>
            </div>
        </div>
    </footer>


    <!-- ================= JAVASCRIPT ================= -->
    <script>
        // Quantity Counter
        let quantity = 1;
        function increaseQuantity() {
            quantity++;
            document.getElementById('quantity').innerText = quantity;
        }

        function decreaseQuantity() {
            if (quantity > 1) {
                quantity--;
                document.getElementById('quantity').innerText = quantity;
            }
        }

        // Image Gallery Switcher (Klik thumbnail untuk ubah foto utama)
        function changeImage(src) {
            document.getElementById('main-image').src = src;
        }
    </script>

</body>

</html>