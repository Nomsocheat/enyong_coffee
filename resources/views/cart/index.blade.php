<!DOCTYPE html>
<html lang="km">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>កន្ត្រក | កាហ្វេ អ៊ីញ៉ុង</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }

    </style>

</head>


<body class="bg-[#f8f3ed] text-[#3b2418]">


<!-- ========================= -->
<!-- NAVBAR -->
<!-- ========================= -->

<nav class="bg-[#3b2418] text-white shadow-lg">

    <div
        class="max-w-7xl mx-auto px-6 py-4
               flex items-center justify-between"
    >

        <!-- Logo -->

        <a
            href="{{ route('home') }}"
            class="flex items-center gap-3"
        >

            <div
                class="w-11 h-11 rounded-2xl
                       bg-[#8b5e3c]
                       flex items-center
                       justify-center
                       text-2xl"
            >
                ☕
            </div>

            <div>

                <h1 class="font-extrabold text-lg">
                    កាហ្វេ អ៊ីញ៉ុង
                </h1>

                <p class="text-xs text-[#d9c5b5]">
                    កាហ្វេឆ្ងាញ់ៗ
                </p>

            </div>

        </a>


        <!-- Menu -->

        <div class="flex items-center gap-3">

            <a
                href="{{ route('products.index') }}"
                class="px-4 py-2
                       rounded-xl
                       hover:bg-white/10
                       transition"
            >
                ☕ ម៉ឺនុយ
            </a>


            <a
                href="{{ route('cart.index') }}"
                class="relative
                       bg-[#8b5e3c]
                       px-4 py-2
                       rounded-xl
                       font-bold"
            >

                🛒 កន្ត្រក

                @if(count($cart) > 0)

                    <span
                        class="absolute
                               -top-2
                               -right-2
                               w-6 h-6
                               rounded-full
                               bg-red-500
                               text-white
                               text-xs
                               flex items-center
                               justify-center"
                    >

                        {{ count($cart) }}

                    </span>

                @endif

            </a>

        </div>

    </div>

</nav>



<!-- ========================= -->
<!-- CONTENT -->
<!-- ========================= -->

<main class="max-w-7xl mx-auto px-6 py-10">


    <!-- Title -->

    <div class="mb-8">

        <p class="text-[#8b5e3c] font-bold">
            ការកម្មង់របស់អ្នក
        </p>

        <h2 class="text-3xl font-extrabold mt-1">
            🛒 កន្ត្រកទំនិញ
        </h2>

        <p class="text-gray-500 mt-2">
            ពិនិត្យកាហ្វេ និងចំនួនដែលអ្នកបានជ្រើសរើស។
        </p>

    </div>



    <!-- Success -->

    @if(session('success'))

        <div
            class="mb-6
                   bg-green-50
                   border border-green-200
                   text-green-700
                   px-5 py-4
                   rounded-2xl"
        >

            ✓
            {{ session('success') }}

        </div>

    @endif



    @if(count($cart) > 0)


        <div
            class="grid
                   grid-cols-1
                   lg:grid-cols-3
                   gap-8"
        >


            <!-- ========================= -->
            <!-- ITEMS -->
            <!-- ========================= -->

            <div class="lg:col-span-2 space-y-5">


                @foreach($cart as $item)

                    <div
                        class="bg-white
                               rounded-3xl
                               shadow-sm
                               p-5"
                    >

                        <div
                            class="flex flex-col
                                   sm:flex-row
                                   gap-5"
                        >


                            <!-- IMAGE -->

                            <div class="flex-shrink-0">


                                @if(!empty($item['image_url']))

                                    <img
                                        src="{{ $item['image_url'] }}"
                                        alt="{{ $item['name'] }}"
                                        class="w-28 h-28
                                               rounded-2xl
                                               object-cover"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >

                                    <div
                                        class="w-28 h-28
                                               rounded-2xl
                                               bg-[#ead8c5]
                                               items-center
                                               justify-center
                                               text-4xl"
                                        style="display:none;"
                                    >
                                        ☕
                                    </div>


                                @elseif(!empty($item['image']))


                                    @if(
                                        str_starts_with(
                                            $item['image'],
                                            'http://'
                                        )
                                        ||
                                        str_starts_with(
                                            $item['image'],
                                            'https://'
                                        )
                                    )

                                        <img
                                            src="{{ $item['image'] }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-28 h-28
                                                   rounded-2xl
                                                   object-cover"
                                        >

                                    @else

                                        <img
                                            src="{{ asset(
                                                'storage/' . $item['image']
                                            ) }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-28 h-28
                                                   rounded-2xl
                                                   object-cover"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                        >

                                        <div
                                            class="w-28 h-28
                                                   rounded-2xl
                                                   bg-[#ead8c5]
                                                   items-center
                                                   justify-center
                                                   text-4xl"
                                            style="display:none;"
                                        >
                                            ☕
                                        </div>

                                    @endif


                                @else

                                    <div
                                        class="w-28 h-28
                                               rounded-2xl
                                               bg-[#ead8c5]
                                               flex items-center
                                               justify-center
                                               text-4xl"
                                    >
                                        ☕
                                    </div>

                                @endif

                            </div>



                            <!-- DETAILS -->

                            <div class="flex-1">


                                <div
                                    class="flex
                                           flex-col
                                           sm:flex-row
                                           sm:items-start
                                           sm:justify-between
                                           gap-3"
                                >

                                    <div>

                                        <h3
                                            class="text-xl
                                                   font-extrabold"
                                        >

                                            {{ $item['name'] }}

                                        </h3>

                                        <p
                                            class="text-[#8b5e3c]
                                                   font-bold
                                                   mt-1"
                                        >

                                            {{ number_format($item['price']) }}៛

                                        </p>

                                    </div>


                                    <!-- REMOVE -->

                                    <a
                                        href="{{ route(
                                            'cart.remove',
                                            $item['id']
                                        ) }}"
                                        onclick="return confirm(
                                            'តើអ្នកចង់លុបកាហ្វេនេះមែនទេ?'
                                        )"
                                        class="text-red-500
                                               hover:text-red-700
                                               font-bold"
                                    >

                                        🗑️ លុប

                                    </a>

                                </div>



                                <!-- QUANTITY -->

                                <div
                                    class="flex
                                           flex-col
                                           sm:flex-row
                                           sm:items-center
                                           justify-between
                                           gap-4
                                           mt-6"
                                >


                                    <form
                                        action="{{ route(
                                            'cart.update',
                                            $item['id']
                                        ) }}"
                                        method="POST"
                                        class="flex items-center gap-3"
                                    >

                                        @csrf

                                        <label class="font-bold">
                                            ចំនួន
                                        </label>


                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $item['quantity'] }}"
                                            min="1"
                                            max="99"
                                            class="w-24
                                                   border
                                                   border-gray-200
                                                   rounded-xl
                                                   px-4 py-2
                                                   text-center
                                                   font-bold
                                                   focus:outline-none
                                                   focus:ring-2
                                                   focus:ring-[#8b5e3c]"
                                        >


                                        <button
                                            type="submit"
                                            class="bg-[#6f4e37]
                                                   hover:bg-[#4b2e20]
                                                   text-white
                                                   px-4 py-2
                                                   rounded-xl
                                                   font-bold
                                                   transition"
                                        >

                                            កែប្រែ

                                        </button>

                                    </form>



                                    <!-- SUBTOTAL -->

                                    <div class="text-left sm:text-right">

                                        <p class="text-gray-500 text-sm">
                                            សរុប
                                        </p>

                                        <p
                                            class="text-xl
                                                   font-extrabold
                                                   text-[#6f4e37]"
                                        >

                                            {{ number_format(
                                                $item['price'] *
                                                $item['quantity']
                                            ) }}៛

                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach



                <!-- CLEAR -->

                <div class="flex justify-end">

                    <a
                        href="{{ route('cart.clear') }}"
                        onclick="return confirm(
                            'តើអ្នកចង់សម្អាតកន្ត្រកទាំងអស់មែនទេ?'
                        )"
                        class="text-red-500
                               hover:text-red-700
                               font-bold"
                    >

                        🗑️ សម្អាតកន្ត្រកទាំងអស់

                    </a>

                </div>

            </div>



            <!-- ========================= -->
            <!-- SUMMARY -->
            <!-- ========================= -->

            <div>

                <div
                    class="bg-white
                           rounded-3xl
                           shadow-sm
                           p-6
                           sticky top-6"
                >

                    <h3
                        class="text-xl
                               font-extrabold
                               mb-6"
                    >

                        📋 សង្ខេបការកម្មង់

                    </h3>



                    <div
                        class="flex
                               justify-between
                               text-gray-600
                               mb-4"
                    >

                        <span>
                            ចំនួនមុខ
                        </span>

                        <span class="font-bold">

                            {{ count($cart) }}

                            មុខ

                        </span>

                    </div>



                    <div
                        class="border-t
                               border-gray-100
                               pt-5
                               flex
                               justify-between
                               items-center"
                    >

                        <span class="font-bold">
                            តម្លៃសរុប
                        </span>

                        <span
                            class="text-2xl
                                   font-extrabold
                                   text-[#6f4e37]"
                        >

                            {{ number_format($total) }}៛

                        </span>

                    </div>



                    <!-- CHECKOUT -->

                    <a
                        href="{{ url('/checkout') }}"
                        class="block
                               text-center
                               bg-[#6f4e37]
                               hover:bg-[#4b2e20]
                               text-white
                               font-extrabold
                               py-4
                               rounded-2xl
                               mt-6
                               transition"
                    >

                        🧾 បន្តទៅការទូទាត់

                    </a>



                    <!-- CONTINUE SHOPPING -->

                    <a
                        href="{{ route('products.index') }}"
                        class="block
                               text-center
                               border-2
                               border-[#ead8c5]
                               text-[#6f4e37]
                               font-bold
                               py-3
                               rounded-2xl
                               mt-3
                               hover:bg-[#faf7f3]
                               transition"
                    >

                        ← បន្តជ្រើសរើសកាហ្វេ

                    </a>

                </div>

            </div>

        </div>


    @else


        <!-- ========================= -->
        <!-- EMPTY CART -->
        <!-- ========================= -->

        <div
            class="bg-white
                   rounded-3xl
                   shadow-sm
                   text-center
                   py-20
                   px-6"
        >

            <div
                class="w-24 h-24
                       mx-auto
                       rounded-3xl
                       bg-[#f3e6d7]
                       flex items-center
                       justify-center
                       text-5xl"
            >

                🛒

            </div>


            <h3
                class="text-2xl
                       font-extrabold
                       mt-6"
            >

                កន្ត្រករបស់អ្នកទទេ

            </h3>


            <p class="text-gray-500 mt-3">

                សូមជ្រើសរើសកាហ្វេដែលអ្នកចូលចិត្ត
                ហើយបន្ថែមទៅក្នុងកន្ត្រក។

            </p>


            <a
                href="{{ route('products.index') }}"
                class="inline-flex
                       items-center
                       gap-2
                       mt-7
                       bg-[#6f4e37]
                       hover:bg-[#4b2e20]
                       text-white
                       px-7 py-3
                       rounded-xl
                       font-bold
                       transition"
            >

                ☕ ទៅមើលម៉ឺនុយ

            </a>

        </div>

    @endif


</main>



<!-- ========================= -->
<!-- FOOTER -->
<!-- ========================= -->

<footer
    class="bg-[#3b2418]
           text-white
           mt-12"
>

    <div
        class="max-w-7xl
               mx-auto
               px-6
               py-8
               text-center"
    >

        <p class="font-bold">
            ☕ កាហ្វេ អ៊ីញ៉ុង
        </p>

        <p
            class="text-sm
                   text-[#d9c5b5]
                   mt-2"
        >

            កាហ្វេឆ្ងាញ់ • សេវាកម្មល្អ • តម្លៃសមរម្យ

        </p>

    </div>

</footer>


</body>
</html>