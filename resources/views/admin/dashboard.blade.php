<!DOCTYPE html>
<html lang="km">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        ផ្ទាំងគ្រប់គ្រង | កាហ្វេ អ៊ីញ៉ុង
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>

        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            transform: translateX(3px);
        }

    </style>

</head>


<body class="bg-[#f8f3ed] text-[#3b2418]">


<div class="flex min-h-screen">


    <!-- ================================================= -->
    <!-- SIDEBAR -->
    <!-- ================================================= -->

    <aside class="hidden md:flex w-72 bg-[#3b2418] text-white flex-col">


        <!-- LOGO -->

        <div class="px-7 py-7 border-b border-[#634534]">

            <div class="flex items-center gap-3">

                <div
                    class="w-12 h-12
                           rounded-2xl
                           bg-[#8b5e3c]
                           flex items-center
                           justify-center
                           text-2xl
                           shadow-lg"
                >
                    ☕
                </div>


                <div>

                    <h1 class="text-xl font-extrabold">
                        កាហ្វេ អ៊ីញ៉ុង
                    </h1>

                    <p class="text-xs text-[#d9c5b5] mt-1">
                        ប្រព័ន្ធគ្រប់គ្រង
                    </p>

                </div>

            </div>

        </div>



        <!-- ================================================= -->
        <!-- NAVIGATION -->
        <!-- ================================================= -->

        <nav class="flex-1 px-4 py-6">


            <p
                class="text-xs
                       text-[#bfa99a]
                       font-bold
                       px-5
                       mb-3"
            >
                ម៉ឺនុយ
            </p>



            <!-- DASHBOARD -->

            <a
                href="{{ route('admin.dashboard') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       bg-[#6f4e37]
                       font-bold
                       mb-2"
            >

                <span class="text-xl">
                    📊
                </span>

                <span>
                    ផ្ទាំងគ្រប់គ្រង
                </span>

            </a>



            <!-- PRODUCTS -->

            <a
                href="{{ route('admin.products.index') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       hover:bg-[#4b2e20]
                       mb-2"
            >

                <span class="text-xl">
                    ☕
                </span>

                <span>
                    គ្រប់គ្រងកាហ្វេ
                </span>

            </a>



            <!-- MENU -->

            <a
                href="{{ route('products.index') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       hover:bg-[#4b2e20]
                       mb-2"
            >

                <span class="text-xl">
                    🛒
                </span>

                <span>
                    មើលម៉ឺនុយ
                </span>

            </a>



            <!-- ORDERS -->

            <a
                href="{{ route('admin.orders.index') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       hover:bg-[#4b2e20]
                       mb-2"
            >

                <span class="text-xl">
                    📦
                </span>

                <span>
                    ការកម្មង់
                </span>

            </a>



            <!-- CUSTOMERS -->

            <a
                href="{{ route('admin.customers.index') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       hover:bg-[#4b2e20]"
            >

                <span class="text-xl">
                    👥
                </span>

                <span>
                    អតិថិជន
                </span>

            </a>


        </nav>



        <!-- ================================================= -->
        <!-- BOTTOM -->
        <!-- ================================================= -->

        <div class="px-4 py-5 border-t border-[#634534]">

            <a
                href="{{ route('home') }}"
                class="sidebar-link
                       flex
                       items-center
                       gap-4
                       px-5
                       py-4
                       rounded-2xl
                       hover:bg-[#4b2e20]"
            >

                <span class="text-xl">
                    🏠
                </span>

                <span>
                    ទៅកាន់ Website
                </span>

            </a>

        </div>

    </aside>



    <!-- ================================================= -->
    <!-- MAIN -->
    <!-- ================================================= -->

    <main class="flex-1">


        <!-- ================================================= -->
        <!-- TOPBAR -->
        <!-- ================================================= -->

        <header
            class="bg-white
                   border-b
                   px-6
                   md:px-10
                   py-5"
        >

            <div class="flex items-center justify-between">


                <div>

                    <p class="text-gray-500 text-sm">
                        សួស្តី 👋
                    </p>

                    <h2 class="text-2xl font-extrabold mt-1">
                        ផ្ទាំងគ្រប់គ្រង
                    </h2>

                </div>



                <div class="flex items-center gap-4">


                    <div class="hidden sm:block text-right">

                        <p class="font-bold">
                            អ្នកគ្រប់គ្រង
                        </p>

                        <p class="text-xs text-gray-500">
                            ប្រព័ន្ធគ្រប់គ្រងហាង
                        </p>

                    </div>


                    <div
                        class="w-11
                               h-11
                               rounded-full
                               bg-[#ead8c5]
                               flex
                               items-center
                               justify-center
                               text-xl"
                    >
                        👨‍💼
                    </div>

                </div>

            </div>

        </header>



        <!-- ================================================= -->
        <!-- CONTENT -->
        <!-- ================================================= -->

        <div class="p-6 md:p-10">


            <!-- ================================================= -->
            <!-- WELCOME -->
            <!-- ================================================= -->

            <div
                class="bg-gradient-to-r
                       from-[#6f4e37]
                       to-[#9b6b47]
                       rounded-3xl
                       p-7
                       md:p-9
                       text-white
                       mb-8
                       shadow-lg"
            >

                <p class="text-[#ead8c5]">
                    ប្រព័ន្ធគ្រប់គ្រងហាង
                </p>


                <h2 class="text-3xl font-extrabold mt-2">
                    សូមស្វាគមន៍មកកាន់
                    កាហ្វេ អ៊ីញ៉ុង ☕
                </h2>


                <p class="text-[#f0dfd0] mt-3">
                    គ្រប់គ្រងម៉ឺនុយ ការកម្មង់
                    និងព័ត៌មានអតិថិជនរបស់អ្នកនៅទីនេះ។
                </p>


                <div class="flex flex-wrap gap-3 mt-6">


                    <!-- ADD PRODUCT -->

                    <a
                        href="{{ route('admin.products.create') }}"
                        class="inline-flex
                               items-center
                               gap-2
                               bg-white
                               text-[#6f4e37]
                               px-5
                               py-3
                               rounded-xl
                               font-bold
                               hover:bg-[#f8eee5]
                               transition"
                    >

                        ➕
                        បន្ថែមកាហ្វេ

                    </a>



                    <!-- ORDERS -->

                    <a
                        href="{{ route('admin.orders.index') }}"
                        class="inline-flex
                               items-center
                               gap-2
                               bg-[#5d402e]
                               text-white
                               px-5
                               py-3
                               rounded-xl
                               font-bold
                               hover:bg-[#4b3325]
                               transition"
                    >

                        📦
                        មើលការកម្មង់

                    </a>



                    <!-- MENU -->

                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex
                               items-center
                               gap-2
                               bg-[#5d402e]
                               text-white
                               px-5
                               py-3
                               rounded-xl
                               font-bold
                               hover:bg-[#4b3325]
                               transition"
                    >

                        ☕
                        មើលម៉ឺនុយ

                    </a>

                </div>

            </div>



            <!-- ================================================= -->
            <!-- STATISTICS -->
            <!-- ================================================= -->

            <div
                class="grid
                       sm:grid-cols-2
                       xl:grid-cols-4
                       gap-6
                       mb-10"
            >


                <!-- PRODUCTS -->

                <a
                    href="{{ route('admin.products.index') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition"
                >

                    <div class="flex justify-between items-start">


                        <div>

                            <p class="text-gray-500">
                                មុខកាហ្វេ
                            </p>


                            <h3
                                class="text-3xl
                                       font-extrabold
                                       mt-2"
                            >
                                {{ $totalProducts }}
                            </h3>


                            <p class="text-sm text-green-600 mt-2">
                                ☕ មុខកាហ្វេសរុប
                            </p>

                        </div>


                        <div
                            class="w-14
                                   h-14
                                   rounded-2xl
                                   bg-[#f3e6d7]
                                   flex
                                   items-center
                                   justify-center
                                   text-2xl"
                        >
                            ☕
                        </div>

                    </div>

                </a>



                <!-- ORDERS -->

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition"
                >

                    <div class="flex justify-between items-start">


                        <div>

                            <p class="text-gray-500">
                                ការកម្មង់
                            </p>


                            <h3
                                class="text-3xl
                                       font-extrabold
                                       mt-2"
                            >
                                {{ $totalOrders }}
                            </h3>


                            <p class="text-sm text-blue-600 mt-2">
                                📦 ការកម្មង់សរុប
                            </p>

                        </div>


                        <div
                            class="w-14
                                   h-14
                                   rounded-2xl
                                   bg-blue-50
                                   flex
                                   items-center
                                   justify-center
                                   text-2xl"
                        >
                            📦
                        </div>

                    </div>

                </a>



                <!-- CUSTOMERS -->

                <a
                    href="{{ route('admin.customers.index') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition"
                >

                    <div class="flex justify-between items-start">


                        <div>

                            <p class="text-gray-500">
                                អតិថិជន
                            </p>


                            <h3
                                class="text-3xl
                                       font-extrabold
                                       mt-2"
                            >
                                {{ $totalCustomers }}
                            </h3>


                            <p class="text-sm text-purple-600 mt-2">
                                👥 អតិថិជនសរុប
                            </p>

                        </div>


                        <div
                            class="w-14
                                   h-14
                                   rounded-2xl
                                   bg-purple-50
                                   flex
                                   items-center
                                   justify-center
                                   text-2xl"
                        >
                            👥
                        </div>

                    </div>

                </a>



                <!-- SALES -->

                <div
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-md
                           transition"
                >

                    <div class="flex justify-between items-start">


                        <div>

                            <p class="text-gray-500">
                                ចំណូល
                            </p>


                            <h3
                                class="text-3xl
                                       font-extrabold
                                       mt-2"
                            >
                                {{ number_format($totalSales) }}៛
                            </h3>


                            <p class="text-sm text-orange-600 mt-2">
                                💰 ចំណូលសរុប
                            </p>

                        </div>


                        <div
                            class="w-14
                                   h-14
                                   rounded-2xl
                                   bg-orange-50
                                   flex
                                   items-center
                                   justify-center
                                   text-2xl"
                        >
                            💰
                        </div>

                    </div>

                </div>

            </div>



            <!-- ================================================= -->
            <!-- QUICK ACTIONS -->
            <!-- ================================================= -->

            <div
                class="grid
                       md:grid-cols-3
                       gap-6
                       mb-10"
            >


                <!-- ADD -->

                <a
                    href="{{ route('admin.products.create') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition
                           group"
                >

                    <div
                        class="w-14
                               h-14
                               rounded-2xl
                               bg-[#f3e6d7]
                               flex
                               items-center
                               justify-center
                               text-2xl
                               group-hover:scale-110
                               transition"
                    >
                        ➕
                    </div>


                    <h3 class="font-extrabold text-lg mt-5">
                        បន្ថែមកាហ្វេថ្មី
                    </h3>


                    <p class="text-gray-500 text-sm mt-2">
                        បញ្ចូលកាហ្វេ ឬភេសជ្ជៈថ្មីទៅក្នុងម៉ឺនុយ។
                    </p>

                </a>



                <!-- MANAGE -->

                <a
                    href="{{ route('admin.products.index') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition
                           group"
                >

                    <div
                        class="w-14
                               h-14
                               rounded-2xl
                               bg-[#ead8c5]
                               flex
                               items-center
                               justify-center
                               text-2xl
                               group-hover:scale-110
                               transition"
                    >
                        ☕
                    </div>


                    <h3 class="font-extrabold text-lg mt-5">
                        គ្រប់គ្រងកាហ្វេ
                    </h3>


                    <p class="text-gray-500 text-sm mt-2">
                        កែប្រែ លុប និងគ្រប់គ្រងកាហ្វេទាំងអស់។
                    </p>

                </a>



                <!-- ORDERS -->

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="bg-white
                           rounded-3xl
                           p-6
                           shadow-sm
                           hover:shadow-lg
                           transition
                           group"
                >

                    <div
                        class="w-14
                               h-14
                               rounded-2xl
                               bg-blue-50
                               flex
                               items-center
                               justify-center
                               text-2xl
                               group-hover:scale-110
                               transition"
                    >
                        📦
                    </div>


                    <h3 class="font-extrabold text-lg mt-5">
                        ការកម្មង់
                    </h3>


                    <p class="text-gray-500 text-sm mt-2">
                        មើល និងគ្រប់គ្រងការកម្មង់របស់អតិថិជន។
                    </p>

                </a>

            </div>



            <!-- ================================================= -->
            <!-- RECENT PRODUCTS -->
            <!-- ================================================= -->

            <div
                class="bg-white
                       rounded-3xl
                       shadow-sm
                       overflow-hidden"
            >


                <div class="px-6 py-6 border-b">

                    <div
                        class="flex
                               flex-col
                               sm:flex-row
                               sm:items-center
                               sm:justify-between
                               gap-3"
                    >

                        <div>

                            <h3 class="text-xl font-extrabold">
                                មុខកាហ្វេថ្មីៗ
                            </h3>

                            <p class="text-gray-500 text-sm mt-1">
                                មុខកាហ្វេដែលបានបញ្ចូលថ្មីៗ
                            </p>

                        </div>


                        <a
                            href="{{ route('admin.products.index') }}"
                            class="text-[#6f4e37]
                                   font-bold
                                   hover:text-[#3b2418]"
                        >
                            មើលទាំងអស់ →
                        </a>

                    </div>

                </div>



                <!-- TABLE -->

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-[#faf7f3]">

                            <tr
                                class="text-left
                                       text-gray-500
                                       text-sm"
                            >

                                <th class="px-6 py-4">
                                    កាហ្វេ
                                </th>

                                <th class="px-6 py-4">
                                    ប្រភេទ
                                </th>

                                <th class="px-6 py-4">
                                    តម្លៃ
                                </th>

                                <th class="px-6 py-4">
                                    ស្ថានភាព
                                </th>

                            </tr>

                        </thead>



                        <tbody>


                            @forelse($recentProducts as $product)


                                <tr
                                    class="border-t
                                           hover:bg-[#fffaf3]
                                           transition"
                                >


                                    <!-- PRODUCT -->

                                    <td class="px-6 py-5">

                                        <div
                                            class="flex
                                                   items-center
                                                   gap-4"
                                        >


                                            @if($product->image)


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


                                                    <img
                                                        src="{{ $product->image }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-14
                                                               h-14
                                                               rounded-xl
                                                               object-cover"
                                                    >


                                                @else


                                                    <img
                                                        src="{{ asset(
                                                            'storage/' .
                                                            $product->image
                                                        ) }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-14
                                                               h-14
                                                               rounded-xl
                                                               object-cover"
                                                    >


                                                @endif


                                            @elseif($product->image_url)


                                                <img
                                                    src="{{ $product->image_url }}"
                                                    alt="{{ $product->name }}"
                                                    class="w-14
                                                           h-14
                                                           rounded-xl
                                                           object-cover"
                                                >


                                            @else


                                                <div
                                                    class="w-14
                                                           h-14
                                                           rounded-xl
                                                           bg-[#ead8c5]
                                                           flex
                                                           items-center
                                                           justify-center
                                                           text-2xl"
                                                >
                                                    ☕
                                                </div>


                                            @endif


                                            <span class="font-bold">
                                                {{ $product->name }}
                                            </span>

                                        </div>

                                    </td>



                                    <!-- CATEGORY -->

                                    <td
                                        class="px-6
                                               py-5
                                               text-gray-600"
                                    >

                                        {{ $product->category->name ?? 'មិនទាន់កំណត់' }}

                                    </td>



                                    <!-- PRICE -->

                                    <td
                                        class="px-6
                                               py-5
                                               font-bold
                                               text-[#8b5e3c]"
                                    >

                                        {{ number_format($product->price) }}៛

                                    </td>



                                    <!-- STATUS -->

                                    <td class="px-6 py-5">


                                        @if($product->is_available)

                                            <span
                                                class="bg-green-100
                                                       text-green-700
                                                       px-3
                                                       py-2
                                                       rounded-full
                                                       text-sm
                                                       font-bold"
                                            >
                                                មានលក់
                                            </span>

                                        @else

                                            <span
                                                class="bg-red-100
                                                       text-red-700
                                                       px-3
                                                       py-2
                                                       rounded-full
                                                       text-sm
                                                       font-bold"
                                            >
                                                អស់
                                            </span>

                                        @endif


                                    </td>

                                </tr>


                            @empty


                                <tr>

                                    <td
                                        colspan="4"
                                        class="px-6
                                               py-16
                                               text-center"
                                    >

                                        <div class="text-5xl">
                                            ☕
                                        </div>


                                        <p
                                            class="text-gray-500
                                                   mt-3"
                                        >
                                            មិនទាន់មានកាហ្វេ
                                        </p>


                                        <a
                                            href="{{ route('admin.products.create') }}"
                                            class="inline-block
                                                   mt-5
                                                   bg-[#6f4e37]
                                                   text-white
                                                   px-5
                                                   py-3
                                                   rounded-xl
                                                   font-bold
                                                   hover:bg-[#4b2e20]"
                                        >

                                            ➕ បន្ថែមកាហ្វេ

                                        </a>

                                    </td>

                                </tr>


                            @endforelse


                        </tbody>

                    </table>

                </div>

            </div>



            <!-- ================================================= -->
            <!-- FOOTER -->
            <!-- ================================================= -->

            <div
                class="text-center
                       text-sm
                       text-gray-500
                       mt-8"
            >

                © {{ date('Y') }}
                កាហ្វេ អ៊ីញ៉ុង
                • ប្រព័ន្ធគ្រប់គ្រងហាង

            </div>

        </div>

    </main>

</div>


</body>

</html>