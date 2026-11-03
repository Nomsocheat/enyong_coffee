<!DOCTYPE html>
<html lang="km">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        ម៉ឺនុយកាហ្វេ | កាហ្វេ អ៊ីញ៉ុង
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>

        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }

        .product-card {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {

            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }

    </style>

</head>


<body class="bg-[#f8f3ed] text-[#3b2418]">


<!-- ================================================= -->
<!-- NAVBAR -->
<!-- ================================================= -->

<nav class="bg-[#3b2418] text-white shadow-lg">

    <div
        class="max-w-7xl mx-auto px-6 py-4
               flex items-center
               justify-between"
    >

        <!-- LOGO -->

        <a
            href="{{ route('home') }}"
            class="flex items-center gap-3"
        >

            <div
                class="w-12 h-12
                       rounded-2xl
                       bg-[#8b5e3c]
                       flex items-center
                       justify-center
                       text-2xl"
            >
                ☕
            </div>


            <div>

                <h1 class="font-extrabold text-xl">
                    កាហ្វេ អ៊ីញ៉ុង
                </h1>

                <p
                    class="text-xs
                           text-[#d9c5b5]"
                >
                    កាហ្វេឆ្ងាញ់ៗ
                </p>

            </div>

        </a>


        <!-- NAVIGATION -->

        <div class="flex items-center gap-2">

            <!-- HOME -->

            <a
                href="{{ route('home') }}"
                class="hidden sm:block
                       px-4 py-2
                       rounded-xl
                       hover:bg-white/10
                       transition"
            >
                ទំព័រដើម
            </a>


            <!-- MENU -->

            <a
                href="{{ route('products.index') }}"
                class="px-4 py-2
                       rounded-xl
                       bg-[#8b5e3c]
                       font-bold"
            >
                ☕ ម៉ឺនុយ
            </a>


            <!-- CART -->

            <a
                href="{{ route('cart.index') }}"
                class="relative
                       px-4 py-2
                       rounded-xl
                       hover:bg-white/10
                       font-bold
                       transition"
            >

                🛒 កន្ត្រក


                @php

                    $cartCount =
                        collect(session('cart', []))
                        ->sum('quantity');

                @endphp


                @if($cartCount > 0)

                    <span
                        class="absolute
                               -top-2
                               -right-2
                               min-w-[24px]
                               h-6
                               px-1
                               bg-red-500
                               rounded-full
                               text-xs
                               font-bold
                               flex
                               items-center
                               justify-center
                               shadow-lg"
                    >
                        {{ $cartCount }}
                    </span>

                @endif

            </a>

        </div>

    </div>

</nav>



<!-- ================================================= -->
<!-- SUCCESS MESSAGE -->
<!-- ================================================= -->

@if(session('success'))

    <div
        class="max-w-7xl
               mx-auto
               px-6
               pt-6"
    >

        <div
            class="bg-green-50
                   border border-green-200
                   text-green-700
                   rounded-2xl
                   px-5 py-4
                   font-bold
                   shadow-sm"
        >

            ✓ {{ session('success') }}

        </div>

    </div>

@endif



<!-- ================================================= -->
<!-- ERROR MESSAGE -->
<!-- ================================================= -->

@if(session('error'))

    <div
        class="max-w-7xl
               mx-auto
               px-6
               pt-6"
    >

        <div
            class="bg-red-50
                   border border-red-200
                   text-red-700
                   rounded-2xl
                   px-5 py-4
                   font-bold
                   shadow-sm"
        >

            ⚠ {{ session('error') }}

        </div>

    </div>

@endif



<!-- ================================================= -->
<!-- VALIDATION ERRORS -->
<!-- ================================================= -->

@if($errors->any())

    <div
        class="max-w-7xl
               mx-auto
               px-6
               pt-6"
    >

        <div
            class="bg-red-50
                   border border-red-200
                   text-red-700
                   rounded-2xl
                   px-5 py-4"
        >

            <ul class="list-disc ml-5">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    </div>

@endif



<!-- ================================================= -->
<!-- HERO -->
<!-- ================================================= -->

<section class="py-14">

    <div
        class="max-w-7xl
               mx-auto
               px-6"
    >

        <div
            class="bg-gradient-to-r
                   from-[#4b2e20]
                   via-[#6f4e37]
                   to-[#8b5e3c]
                   rounded-[2rem]
                   p-8 md:p-12
                   text-white
                   overflow-hidden
                   relative
                   shadow-xl"
        >

            <div
                class="relative
                       z-10
                       max-w-2xl"
            >

                <p
                    class="text-[#ead8c5]
                           font-bold
                           mb-3"
                >

                    ☕ កាហ្វេ អ៊ីញ៉ុង

                </p>


                <h2
                    class="text-3xl
                           md:text-5xl
                           font-extrabold
                           leading-tight"
                >

                    ជ្រើសរើសភេសជ្ជៈ
                    ដែលអ្នកចូលចិត្ត

                </h2>


                <p
                    class="text-[#f3e6d7]
                           mt-5
                           leading-8"
                >

                    ជ្រើសរើសកាហ្វេ និងភេសជ្ជៈ
                    ដែលអ្នកចូលចិត្ត
                    រួចបន្ថែមទៅក្នុងកន្ត្រក
                    ដើម្បីធ្វើការកម្មង់។

                </p>


                <!-- CART BUTTON -->

                <a
                    href="{{ route('cart.index') }}"
                    class="inline-flex
                           items-center
                           gap-2
                           mt-7
                           bg-white
                           text-[#6f4e37]
                           px-6 py-3
                           rounded-xl
                           font-extrabold
                           hover:bg-[#f3e6d7]
                           transition"
                >

                    🛒 មើលកន្ត្រក

                </a>

            </div>


            <div
                class="absolute
                       -right-10
                       -bottom-16
                       text-[180px]
                       opacity-20"
            >

                ☕

            </div>

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- CATEGORIES -->
<!-- ================================================= -->

<section class="pb-6">

    <div
        class="max-w-7xl
               mx-auto
               px-6"
    >

        <div
            class="flex
                   gap-3
                   overflow-x-auto
                   pb-3"
        >

            <!-- ALL -->

            <button
                type="button"
                onclick="filterProducts('all', this)"
                class="category-btn
                       active
                       whitespace-nowrap
                       bg-[#6f4e37]
                       text-white
                       px-5 py-3
                       rounded-xl
                       font-bold
                       transition"
            >

                ទាំងអស់

            </button>


            <!-- CATEGORIES -->

            @foreach($categories as $category)

                <button
                    type="button"
                    onclick="filterProducts(
                        '{{ $category->id }}',
                        this
                    )"
                    class="category-btn
                           whitespace-nowrap
                           bg-white
                           text-[#6f4e37]
                           px-5 py-3
                           rounded-xl
                           font-bold
                           hover:bg-[#f3e6d7]
                           transition"
                >

                    {{ $category->name }}

                </button>

            @endforeach

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- PRODUCTS -->
<!-- ================================================= -->

<section class="pb-16">

    <div
        class="max-w-7xl
               mx-auto
               px-6"
    >

        <!-- TITLE -->

        <div
            class="flex
                   items-center
                   justify-between
                   mb-7"
        >

            <div>

                <h2
                    class="text-2xl
                           md:text-3xl
                           font-extrabold"
                >

                    ម៉ឺនុយរបស់យើង ☕

                </h2>


                <p
                    class="text-gray-500
                           mt-1"
                >

                    ជ្រើសរើសភេសជ្ជៈដែលអ្នកចូលចិត្ត

                </p>

            </div>


            <div
                class="bg-white
                       rounded-xl
                       px-4 py-2
                       text-sm
                       font-bold
                       shadow-sm"
            >

                {{ $products->count() }}

                មុខ

            </div>

        </div>



        <!-- PRODUCT GRID -->

        <div
            id="productGrid"
            class="grid
                   grid-cols-1
                   sm:grid-cols-2
                   lg:grid-cols-3
                   gap-7"
        >


            @forelse($products as $product)


                <!-- PRODUCT CARD -->

                <div
                    class="product-card
                           bg-white
                           rounded-3xl
                           overflow-hidden
                           shadow-sm
                           hover:shadow-xl
                           transition
                           duration-300"
                    data-category="{{ $product->category_id }}"
                >


                    <!-- ================================= -->
                    <!-- IMAGE -->
                    <!-- ================================= -->

                    <div
                        class="relative
                               h-64
                               bg-[#ead8c5]
                               overflow-hidden"
                    >


                        @if($product->image_url)

                            <!-- IMAGE URL -->

                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                                class="w-full
                                       h-full
                                       object-cover
                                       hover:scale-105
                                       transition
                                       duration-500"
                                onerror="
                                    this.style.display='none';
                                    this.nextElementSibling.style.display='flex';
                                "
                            >


                            <div
                                class="absolute
                                       inset-0
                                       bg-[#ead8c5]
                                       items-center
                                       justify-center
                                       text-7xl"
                                style="display:none;"
                            >

                                ☕

                            </div>


                        @elseif($product->image)


                            @if(
                                str_starts_with(
                                    $product->image,
                                    'http://'
                                )
                                ||
                                str_starts_with(
                                    $product->image,
                                    'https://'
                                )
                            )

                                <!-- EXTERNAL IMAGE -->

                                <img
                                    src="{{ $product->image }}"
                                    alt="{{ $product->name }}"
                                    class="w-full
                                           h-full
                                           object-cover
                                           hover:scale-105
                                           transition
                                           duration-500"
                                    onerror="
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='flex';
                                    "
                                >


                                <div
                                    class="absolute
                                           inset-0
                                           bg-[#ead8c5]
                                           items-center
                                           justify-center
                                           text-7xl"
                                    style="display:none;"
                                >

                                    ☕

                                </div>


                            @else

                                <!-- UPLOADED IMAGE -->

                                <img
                                    src="{{ asset(
                                        'storage/' . $product->image
                                    ) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full
                                           h-full
                                           object-cover
                                           hover:scale-105
                                           transition
                                           duration-500"
                                    onerror="
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='flex';
                                    "
                                >


                                <div
                                    class="absolute
                                           inset-0
                                           bg-[#ead8c5]
                                           items-center
                                           justify-center
                                           text-7xl"
                                    style="display:none;"
                                >

                                    ☕

                                </div>

                            @endif


                        @else

                            <!-- NO IMAGE -->

                            <div
                                class="w-full
                                       h-full
                                       flex
                                       items-center
                                       justify-center
                                       text-7xl"
                            >

                                ☕

                            </div>

                        @endif



                        <!-- CATEGORY -->

                        @if($product->category)

                            <div
                                class="absolute
                                       top-4
                                       left-4
                                       bg-white/90
                                       backdrop-blur
                                       px-3 py-2
                                       rounded-xl
                                       text-sm
                                       font-bold
                                       text-[#6f4e37]"
                            >

                                {{ $product->category->name }}

                            </div>

                        @endif


                    </div>



                    <!-- ================================= -->
                    <!-- DETAILS -->
                    <!-- ================================= -->

                    <div class="p-6">


                        <!-- NAME -->

                        <h3
                            class="text-xl
                                   font-extrabold"
                        >

                            {{ $product->name }}

                        </h3>



                        <!-- DESCRIPTION -->

                        @if($product->description)

                            <p
                                class="text-gray-500
                                       text-sm
                                       mt-2
                                       line-clamp-2"
                            >

                                {{ $product->description }}

                            </p>

                        @endif



                        <!-- PRICE + CART -->

                        <div
                            class="flex
                                   items-center
                                   justify-between
                                   gap-3
                                   mt-6"
                        >


                            <!-- PRICE -->

                            <div>

                                <p
                                    class="text-xs
                                           text-gray-400"
                                >

                                    តម្លៃ

                                </p>


                                <p
                                    class="text-xl
                                           font-extrabold
                                           text-[#6f4e37]"
                                >

                                    {{ number_format($product->price) }}៛

                                </p>

                            </div>



                            <!-- ADD CART -->

                            <a
                                href="{{ route(
                                    'cart.add',
                                    $product
                                ) }}"
                                class="inline-flex
                                       items-center
                                       gap-2
                                       bg-[#6f4e37]
                                       hover:bg-[#4b2e20]
                                       text-white
                                       px-5 py-3
                                       rounded-xl
                                       font-bold
                                       transition
                                       shadow-sm
                                       hover:shadow-md"
                            >

                                🛒

                                បន្ថែម

                            </a>

                        </div>

                    </div>

                </div>


            @empty


                <!-- EMPTY -->

                <div
                    class="col-span-full
                           bg-white
                           rounded-3xl
                           py-20
                           text-center
                           shadow-sm"
                >

                    <div
                        class="text-6xl"
                    >

                        ☕

                    </div>


                    <h3
                        class="text-2xl
                               font-extrabold
                               mt-5"
                    >

                        មិនទាន់មានកាហ្វេ

                    </h3>


                    <p
                        class="text-gray-500
                               mt-2"
                    >

                        សូមត្រឡប់មកពេលក្រោយ។

                    </p>

                </div>


            @endforelse

        </div>

    </div>

</section>



<!-- ================================================= -->
<!-- FOOTER -->
<!-- ================================================= -->

<footer
    class="bg-[#3b2418]
           text-white"
>

    <div
        class="max-w-7xl
               mx-auto
               px-6
               py-10
               text-center"
    >

        <div class="text-3xl">
            ☕
        </div>


        <h3
            class="font-extrabold
                   text-xl
                   mt-2"
        >

            កាហ្វេ អ៊ីញ៉ុង

        </h3>


        <p
            class="text-[#d9c5b5]
                   text-sm
                   mt-2"
        >

            កាហ្វេឆ្ងាញ់ • សេវាកម្មល្អ • តម្លៃសមរម្យ

        </p>

    </div>

</footer>



<!-- ================================================= -->
<!-- CATEGORY FILTER JAVASCRIPT -->
<!-- ================================================= -->

<script>

function filterProducts(categoryId, button)
{
    /*
    |--------------------------------------------------------------------------
    | GET PRODUCTS
    |--------------------------------------------------------------------------
    */

    const products =
        document.querySelectorAll('.product-card');


    /*
    |--------------------------------------------------------------------------
    | GET CATEGORY BUTTONS
    |--------------------------------------------------------------------------
    */

    const buttons =
        document.querySelectorAll('.category-btn');


    /*
    |--------------------------------------------------------------------------
    | RESET ALL BUTTONS
    |--------------------------------------------------------------------------
    */

    buttons.forEach(item => {

        item.classList.remove(
            'bg-[#6f4e37]',
            'text-white'
        );

        item.classList.add(
            'bg-white',
            'text-[#6f4e37]'
        );

    });


    /*
    |--------------------------------------------------------------------------
    | ACTIVE BUTTON
    |--------------------------------------------------------------------------
    */

    button.classList.remove(
        'bg-white',
        'text-[#6f4e37]'
    );

    button.classList.add(
        'bg-[#6f4e37]',
        'text-white'
    );


    /*
    |--------------------------------------------------------------------------
    | FILTER PRODUCTS
    |--------------------------------------------------------------------------
    */

    products.forEach(product => {

        const productCategory =
            product.dataset.category;


        if (
            categoryId === 'all' ||
            productCategory === categoryId
        ) {

            product.style.display = 'block';

        } else {

            product.style.display = 'none';

        }

    });

}

</script>


</body>

</html>