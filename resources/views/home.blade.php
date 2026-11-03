<!DOCTYPE html>

<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>កាហ្វេ អ៊ីញ៉ុង</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-[#fffaf3] text-[#3b2418]">

<!-- ================= NAVIGATION ================= -->
<nav class="bg-white/95 backdrop-blur shadow-sm sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-full bg-[#6f4e37] flex items-center justify-center text-2xl">
                ☕
            </div>

            <div>
                <h1 class="text-xl font-extrabold text-[#4b2e20]">
                    កាហ្វេ អ៊ីញ៉ុង
                </h1>

                <p class="text-xs text-gray-500">
                    រសជាតិពិសេស សម្រាប់អ្នក
                </p>
            </div>

        </a>


        <!-- Menu -->
        <div class="hidden md:flex items-center gap-8 font-semibold">

            <a
                href="{{ route('home') }}"
                class="text-[#6f4e37]"
            >
                ទំព័រដើម
            </a>

            <a
                href="#menu"
                class="hover:text-[#6f4e37] transition"
            >
                ម៉ឺនុយ
            </a>

            <a
                href="#about"
                class="hover:text-[#6f4e37] transition"
            >
                អំពីយើង
            </a>

            <a
                href="#contact"
                class="hover:text-[#6f4e37] transition"
            >
                ទំនាក់ទំនង
            </a>

        </div>


        <!-- Cart -->
        @php
            $cartCount = collect(session('cart', []))->sum('quantity');
        @endphp

        <a
            href="{{ route('cart.index') }}"
            class="relative"
        >

            <div class="w-11 h-11 rounded-full bg-[#f4eadf] flex items-center justify-center text-xl hover:bg-[#ead8c5] transition">
                🛒
            </div>

            @if($cartCount > 0)

                <span class="absolute -top-1 -right-1 bg-[#6f4e37] text-white text-xs min-w-5 h-5 px-1 rounded-full flex items-center justify-center">
                    {{ $cartCount }}
                </span>

            @else

                <span class="absolute -top-1 -right-1 bg-[#6f4e37] text-white text-xs min-w-5 h-5 px-1 rounded-full flex items-center justify-center">
                    0
                </span>

            @endif

        </a>

    </div>

</nav>


<!-- ================= HERO ================= -->
<section class="relative overflow-hidden">

    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28">

        <div class="grid md:grid-cols-2 gap-12 items-center">

            <!-- Text -->
            <div>

                <span class="inline-block bg-[#ead8c5] text-[#6f4e37] px-5 py-2 rounded-full text-sm font-bold mb-6">
                    ☕ ស្វាគមន៍មកកាន់ហាងកាហ្វេ
                </span>

                <h2 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">

                    រសជាតិ

                    <span class="text-[#8b5e3c]">
                        កាហ្វេ
                    </span>

                    <br>

                    ដែលអ្នកនឹងស្រឡាញ់

                </h2>

                <p class="text-gray-600 text-lg leading-9 mb-8 max-w-xl">

                    ស្វែងរកកាហ្វេ និងភេសជ្ជៈដែលមានរសជាតិឈ្ងុយឆ្ងាញ់
                    ផលិតដោយគ្រឿងផ្សំមានគុណភាព និងបម្រើជូនអ្នកដោយក្ដីស្រឡាញ់។

                </p>


                <div class="flex flex-wrap gap-4">

                    <!-- Go Product Page -->
                    <a
                        href="{{ route('products.index') }}"
                        class="bg-[#6f4e37] text-white px-7 py-4 rounded-2xl font-bold shadow-lg hover:bg-[#563a29] transition"
                    >
                        ☕ មើលម៉ឺនុយ
                    </a>


                    <!-- About -->
                    <a
                        href="#about"
                        class="border-2 border-[#6f4e37] text-[#6f4e37] px-7 py-4 rounded-2xl font-bold hover:bg-[#6f4e37] hover:text-white transition"
                    >
                        ស្វែងយល់បន្ថែម
                    </a>

                </div>

            </div>


            <!-- Coffee Image -->
            <div class="relative">

                <div class="absolute -inset-6 bg-[#ead8c5] rounded-[3rem] rotate-3"></div>

                <div class="relative bg-[#f5e8d8] rounded-[3rem] p-6 shadow-xl">

                    <img
                        src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80"
                        alt="កាហ្វេ"
                        class="w-full h-[420px] object-cover rounded-[2.3rem]"
                    >

                </div>


                <!-- Floating Card -->
                <div class="absolute -bottom-5 -left-5 bg-white shadow-xl rounded-2xl px-5 py-4">

                    <div class="flex items-center gap-3">

                        <div class="text-3xl">
                            ⭐
                        </div>

                        <div>

                            <p class="font-bold">
                                គុណភាពល្អ
                            </p>

                            <p class="text-sm text-gray-500">
                                រសជាតិពិសេស
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= STATS ================= -->
<section class="bg-[#4b2e20] text-white">

    <div class="max-w-7xl mx-auto px-6 py-10">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">

            <div>
                <h3 class="text-3xl font-extrabold">
                    ៥០០+
                </h3>

                <p class="text-[#e7d5c4] mt-2">
                    អតិថិជន
                </p>
            </div>


            <div>
                <h3 class="text-3xl font-extrabold">
                    ៣០+
                </h3>

                <p class="text-[#e7d5c4] mt-2">
                    ម៉ឺនុយ
                </p>
            </div>


            <div>
                <h3 class="text-3xl font-extrabold">
                    ៥
                </h3>

                <p class="text-[#e7d5c4] mt-2">
                    ឆ្នាំបទពិសោធន៍
                </p>
            </div>


            <div>
                <h3 class="text-3xl font-extrabold">
                    ២៤/៧
                </h3>

                <p class="text-[#e7d5c4] mt-2">
                    សេវាកម្ម
                </p>
            </div>

        </div>

    </div>

</section>


<!-- ================= MENU ================= -->
<section
    id="menu"
    class="max-w-7xl mx-auto px-6 py-20"
>

    <div class="text-center mb-12">

        <span class="text-[#8b5e3c] font-bold">
            ☕ ម៉ឺនុយរបស់យើង
        </span>

        <h2 class="text-4xl font-extrabold mt-3">
            ភេសជ្ជៈពេញនិយម
        </h2>

        <p class="text-gray-500 mt-4">
            ជ្រើសរើសរសជាតិដែលអ្នកចូលចិត្ត
        </p>

    </div>


    <div class="grid md:grid-cols-3 gap-8">


        <!-- Coffee 1 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=700&q=80"
                alt="កាហ្វេទឹកដោះគោ"
                class="w-full h-56 object-cover"
            >

            <div class="p-6">

                <div class="flex justify-between items-center">

                    <h3 class="text-xl font-bold">
                        កាហ្វេទឹកដោះគោ
                    </h3>

                    <span class="text-[#8b5e3c] font-extrabold">
                        ៨,០០០៛
                    </span>

                </div>

                <p class="text-gray-500 mt-3">
                    កាហ្វេឈ្ងុយឆ្ងាញ់ លាយជាមួយទឹកដោះគោមានរសជាតិទន់។
                </p>


                <!-- Product ID = 1 -->
                <a
                    href="{{ route('cart.add', 1) }}"
                    class="block text-center w-full mt-5 bg-[#6f4e37] text-white py-3 rounded-xl font-bold hover:bg-[#563a29] transition"
                >
                    🛒 បន្ថែមទៅកន្ត្រក
                </a>

            </div>

        </div>


        <!-- Coffee 2 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=700&q=80"
                alt="កាហ្វេទឹកកក"
                class="w-full h-56 object-cover"
            >

            <div class="p-6">

                <div class="flex justify-between items-center">

                    <h3 class="text-xl font-bold">
                        កាហ្វេទឹកកក
                    </h3>

                    <span class="text-[#8b5e3c] font-extrabold">
                        ៩,០០០៛
                    </span>

                </div>

                <p class="text-gray-500 mt-3">
                    កាហ្វេត្រជាក់ ស្រស់ស្រាយ សាកសមសម្រាប់ថ្ងៃក្តៅ។
                </p>


                <!-- Product ID = 2 -->
                <a
                    href="{{ route('cart.add', 2) }}"
                    class="block text-center w-full mt-5 bg-[#6f4e37] text-white py-3 rounded-xl font-bold hover:bg-[#563a29] transition"
                >
                    🛒 បន្ថែមទៅកន្ត្រក
                </a>

            </div>

        </div>


        <!-- Coffee 3 -->
        <div class="bg-white rounded-3xl overflow-hidden shadow-md hover:shadow-xl hover:-translate-y-2 transition duration-300">

            <img
                src="https://images.unsplash.com/photo-1572449043416-55f4685c9bb7?auto=format&fit=crop&w=700&q=80"
                alt="ឡាតេ"
                class="w-full h-56 object-cover"
            >

            <div class="p-6">

                <div class="flex justify-between items-center">

                    <h3 class="text-xl font-bold">
                        ឡាតេ
                    </h3>

                    <span class="text-[#8b5e3c] font-extrabold">
                        ១០,០០០៛
                    </span>

                </div>

                <p class="text-gray-500 mt-3">
                    ឡាតេមានរសជាតិទន់ ឈ្ងុយ និងមានភាពស្រស់ស្អាត។
                </p>


                <!-- Product ID = 3 -->
                <a
                    href="{{ route('cart.add', 3) }}"
                    class="block text-center w-full mt-5 bg-[#6f4e37] text-white py-3 rounded-xl font-bold hover:bg-[#563a29] transition"
                >
                    🛒 បន្ថែមទៅកន្ត្រក
                </a>

            </div>

        </div>

    </div>


    <!-- View All Products -->
    <div class="text-center mt-12">

        <a
            href="{{ route('products.index') }}"
            class="inline-block border-2 border-[#6f4e37] text-[#6f4e37] px-8 py-3 rounded-xl font-bold hover:bg-[#6f4e37] hover:text-white transition"
        >
            មើលម៉ឺនុយទាំងអស់ →
        </a>

    </div>

</section>


<!-- ================= ABOUT ================= -->
<section
    id="about"
    class="bg-[#f3e6d7]"
>

    <div class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid md:grid-cols-2 gap-12 items-center">

            <img
                src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=900&q=80"
                alt="ហាងកាហ្វេ"
                class="rounded-[2rem] shadow-xl w-full h-[400px] object-cover"
            >


            <div>

                <span class="text-[#8b5e3c] font-bold">
                    🤎 អំពីហាងរបស់យើង
                </span>

                <h2 class="text-4xl font-extrabold mt-4 mb-6">

                    យើងយកចិត្តទុកដាក់

                    <br>

                    លើរាល់ពែងកាហ្វេ

                </h2>

                <p class="text-gray-600 leading-9">

                    កាហ្វេ អ៊ីញ៉ុង គឺជាកន្លែងដែលយើងចង់នាំមកជូនអ្នក
                    នូវកាហ្វេដែលមានរសជាតិឆ្ងាញ់ បរិយាកាសកក់ក្ដៅ
                    និងសេវាកម្មប្រកបដោយភាពរួសរាយរាក់ទាក់។

                </p>


                <a
                    href="#contact"
                    class="inline-block mt-7 bg-[#6f4e37] text-white px-7 py-3 rounded-xl font-bold hover:bg-[#563a29] transition"
                >
                    ទាក់ទងមកយើង
                </a>

            </div>

        </div>

    </div>

</section>


<!-- ================= CONTACT ================= -->
<section
    id="contact"
    class="max-w-7xl mx-auto px-6 py-20 text-center"
>

    <span class="text-[#8b5e3c] font-bold">
        📞 ទំនាក់ទំនង
    </span>

    <h2 class="text-4xl font-extrabold mt-3">
        មកលេងហាងរបស់យើង
    </h2>

    <p class="text-gray-500 mt-5">
        យើងរង់ចាំស្វាគមន៍អ្នករាល់ថ្ងៃ ❤️
    </p>


    <div class="mt-8 flex flex-wrap justify-center gap-5">

        <div class="bg-white px-6 py-4 rounded-2xl shadow">
            📍 ភ្នំពេញ
        </div>

        <div class="bg-white px-6 py-4 rounded-2xl shadow">
            📞 ០៩៦ ៥៥៥ ៥៥៥៥
        </div>

        <div class="bg-white px-6 py-4 rounded-2xl shadow">
            🕐 ៧:០០ ព្រឹក - ៩:០០ យប់
        </div>

    </div>

</section>


<!-- ================= FOOTER ================= -->
<footer class="bg-[#3b2418] text-white">

    <div class="max-w-7xl mx-auto px-6 py-10 text-center">

        <div class="text-3xl mb-3">
            ☕
        </div>

        <h2 class="text-2xl font-extrabold">
            កាហ្វេ អ៊ីញ៉ុង
        </h2>

        <p class="text-[#d9c5b5] mt-2">
            រសជាតិពិសេស សម្រាប់ថ្ងៃដ៏ពិសេសរបស់អ្នក
        </p>

        <div class="border-t border-[#634534] mt-8 pt-6 text-sm text-[#cdb8a8]">

            © ២០២៦ កាហ្វេ អ៊ីញ៉ុង. រក្សាសិទ្ធិគ្រប់យ៉ាង។

        </div>

    </div>

</footer>


</body>
</html>