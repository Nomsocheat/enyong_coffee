<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>គ្រប់គ្រងកាហ្វេ | កាហ្វេ អ៊ីញ៉ុង</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }
    </style>
</head>


<body class="bg-[#f8f3ed] text-[#3b2418]">

<div class="min-h-screen">


    <!-- ========================================= -->
    <!-- TOPBAR -->
    <!-- ========================================= -->

    <header class="bg-[#3b2418] text-white shadow-lg">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex flex-col sm:flex-row
                        sm:items-center sm:justify-between gap-4">


                <!-- Logo -->

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl
                                bg-[#8b5e3c]
                                flex items-center justify-center
                                text-2xl">

                        ☕

                    </div>

                    <div>

                        <h1 class="text-xl font-extrabold">
                            កាហ្វេ អ៊ីញ៉ុង
                        </h1>

                        <p class="text-xs text-[#d9c5b5]">
                            គ្រប់គ្រងម៉ឺនុយកាហ្វេ
                        </p>

                    </div>

                </div>


                <!-- Dashboard -->

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center justify-center gap-2
                           bg-[#6f4e37]
                           hover:bg-[#8b5e3c]
                           px-5 py-3 rounded-xl
                           font-bold transition"
                >

                    📊
                    ផ្ទាំងគ្រប់គ្រង

                </a>

            </div>

        </div>

    </header>



    <!-- ========================================= -->
    <!-- CONTENT -->
    <!-- ========================================= -->

    <main class="max-w-7xl mx-auto px-6 py-8">


        <!-- Page Header -->

        <div class="flex flex-col md:flex-row
                    md:items-center md:justify-between
                    gap-5 mb-8">


            <div>

                <p class="text-[#8b5e3c] font-bold">
                    ប្រព័ន្ធគ្រប់គ្រង
                </p>

                <h2 class="text-3xl font-extrabold mt-1">
                    គ្រប់គ្រងកាហ្វេ ☕
                </h2>

                <p class="text-gray-500 mt-2">
                    បន្ថែម កែប្រែ និងលុបកាហ្វេរបស់អ្នក។
                </p>

            </div>


            <!-- Add Button -->

            <a
                href="{{ route('admin.products.create') }}"
                class="inline-flex items-center justify-center gap-2
                       bg-[#6f4e37]
                       hover:bg-[#4b2e20]
                       text-white
                       px-6 py-3 rounded-xl
                       font-bold shadow-md
                       transition"
            >

                <span class="text-xl">
                    +
                </span>

                បន្ថែមកាហ្វេ

            </a>

        </div>



        <!-- ========================================= -->
        <!-- SUCCESS MESSAGE -->
        <!-- ========================================= -->

        @if(session('success'))

            <div
                class="mb-6 bg-green-50
                       border border-green-200
                       text-green-700
                       px-5 py-4 rounded-2xl
                       flex items-center gap-3"
            >

                <div
                    class="w-9 h-9 rounded-full
                           bg-green-100
                           flex items-center
                           justify-center"
                >

                    ✓

                </div>

                <p class="font-bold">
                    {{ session('success') }}
                </p>

            </div>

        @endif



        <!-- ========================================= -->
        <!-- ERROR MESSAGE -->
        <!-- ========================================= -->

        @if($errors->any())

            <div
                class="mb-6 bg-red-50
                       border border-red-200
                       text-red-700
                       px-5 py-4 rounded-2xl"
            >

                <p class="font-bold mb-2">
                    ⚠️ មានបញ្ហា
                </p>

                <ul class="list-disc ml-6 text-sm">

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif



        <!-- ========================================= -->
        <!-- PRODUCT COUNT -->
        <!-- ========================================= -->

        <div
            class="bg-white rounded-2xl
                   shadow-sm
                   px-6 py-5
                   mb-6"
        >

            <div class="flex items-center gap-4">

                <div
                    class="w-12 h-12 rounded-xl
                           bg-[#f3e6d7]
                           flex items-center justify-center
                           text-2xl"
                >

                    ☕

                </div>

                <div>

                    <p class="text-gray-500 text-sm">
                        កាហ្វេសរុប
                    </p>

                    <p class="text-2xl font-extrabold">

                        {{ $products->count() }}

                        <span class="text-base text-gray-500">
                            មុខ
                        </span>

                    </p>

                </div>

            </div>

        </div>



        <!-- ========================================= -->
        <!-- PRODUCT TABLE -->
        <!-- ========================================= -->

        <div
            class="bg-white rounded-3xl
                   shadow-sm overflow-hidden"
        >


            <!-- Table Header -->

            <div class="px-6 py-6 border-b">

                <h3 class="text-xl font-extrabold">
                    បញ្ជីកាហ្វេ
                </h3>

                <p class="text-gray-500 text-sm mt-1">
                    កាហ្វេទាំងអស់ដែលមាននៅក្នុងប្រព័ន្ធ
                </p>

            </div>



            <!-- Table -->

            <div class="overflow-x-auto">

                <table class="w-full">


                    <!-- Head -->

                    <thead class="bg-[#faf7f3]">

                        <tr class="text-left text-gray-500 text-sm">

                            <th class="px-6 py-4">
                                លេខ
                            </th>

                            <th class="px-6 py-4">
                                រូបភាព
                            </th>

                            <th class="px-6 py-4">
                                ឈ្មោះកាហ្វេ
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

                            <th class="px-6 py-4 text-center">
                                សកម្មភាព
                            </th>

                        </tr>

                    </thead>



                    <!-- Body -->

                    <tbody>

                        @forelse($products as $product)

                            <tr
                                class="border-t
                                       hover:bg-[#fffaf3]
                                       transition"
                            >


                                <!-- Number -->

                                <td class="px-6 py-5">

                                    <span class="font-bold text-gray-500">
                                        {{ $loop->iteration }}
                                    </span>

                                </td>



                                <!-- ================================= -->
                                <!-- IMAGE -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    @if($product->image_url)

                                        <!-- IMAGE URL -->

                                        <div class="relative">

                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->name }}"
                                                class="w-16 h-16
                                                       rounded-2xl
                                                       object-cover
                                                       shadow-sm"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                            >

                                            <div
                                                class="w-16 h-16
                                                       rounded-2xl
                                                       bg-[#ead8c5]
                                                       items-center
                                                       justify-center
                                                       text-2xl"
                                                style="display:none;"
                                            >

                                                ☕

                                            </div>

                                        </div>


                                    @elseif($product->image)

                                        <!-- IMAGE -->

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

                                            <!-- OLD URL -->

                                            <img
                                                src="{{ $product->image }}"
                                                alt="{{ $product->name }}"
                                                class="w-16 h-16
                                                       rounded-2xl
                                                       object-cover
                                                       shadow-sm"
                                            >

                                        @else

                                            <!-- UPLOADED IMAGE -->

                                            <div class="relative">

                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="w-16 h-16
                                                           rounded-2xl
                                                           object-cover
                                                           shadow-sm"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                >

                                                <div
                                                    class="w-16 h-16
                                                           rounded-2xl
                                                           bg-[#ead8c5]
                                                           items-center
                                                           justify-center
                                                           text-2xl"
                                                    style="display:none;"
                                                >

                                                    ☕

                                                </div>

                                            </div>

                                        @endif


                                    @else

                                        <!-- NO IMAGE -->

                                        <div
                                            class="w-16 h-16
                                                   rounded-2xl
                                                   bg-[#ead8c5]
                                                   flex items-center
                                                   justify-center
                                                   text-2xl"
                                        >

                                            ☕

                                        </div>

                                    @endif

                                </td>



                                <!-- ================================= -->
                                <!-- NAME -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    <div>

                                        <p class="font-extrabold">
                                            {{ $product->name }}
                                        </p>


                                        @if($product->description)

                                            <p
                                                class="text-gray-500
                                                       text-sm
                                                       mt-1
                                                       max-w-xs
                                                       truncate"
                                            >

                                                {{ $product->description }}

                                            </p>

                                        @endif

                                    </div>

                                </td>



                                <!-- ================================= -->
                                <!-- CATEGORY -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    <span
                                        class="bg-[#f3e6d7]
                                               text-[#6f4e37]
                                               px-3 py-2
                                               rounded-full
                                               text-sm
                                               font-bold"
                                    >

                                        {{ $product->category->name ?? 'មិនទាន់កំណត់' }}

                                    </span>

                                </td>



                                <!-- ================================= -->
                                <!-- PRICE -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    <span
                                        class="font-extrabold
                                               text-[#8b5e3c]"
                                    >

                                        {{ number_format($product->price) }}៛

                                    </span>

                                </td>



                                <!-- ================================= -->
                                <!-- STATUS -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    @if($product->is_available)

                                        <span
                                            class="inline-flex
                                                   items-center gap-2
                                                   bg-green-100
                                                   text-green-700
                                                   px-3 py-2
                                                   rounded-full
                                                   text-sm
                                                   font-bold"
                                        >

                                            <span
                                                class="w-2 h-2
                                                       rounded-full
                                                       bg-green-500"
                                            >
                                            </span>

                                            មានលក់

                                        </span>

                                    @else

                                        <span
                                            class="inline-flex
                                                   items-center gap-2
                                                   bg-red-100
                                                   text-red-700
                                                   px-3 py-2
                                                   rounded-full
                                                   text-sm
                                                   font-bold"
                                        >

                                            <span
                                                class="w-2 h-2
                                                       rounded-full
                                                       bg-red-500"
                                            >
                                            </span>

                                            អស់

                                        </span>

                                    @endif

                                </td>



                                <!-- ================================= -->
                                <!-- ACTIONS -->
                                <!-- ================================= -->

                                <td class="px-6 py-5">

                                    <div
                                        class="flex items-center
                                               justify-center
                                               gap-2"
                                    >


                                        <!-- EDIT -->

                                        <a
                                            href="{{ route(
                                                'admin.products.edit',
                                                $product
                                            ) }}"
                                            class="w-10 h-10
                                                   rounded-xl
                                                   bg-blue-50
                                                   text-blue-600
                                                   flex items-center
                                                   justify-center
                                                   hover:bg-blue-100
                                                   transition"
                                            title="កែប្រែ"
                                        >

                                            ✏️

                                        </a>



                                        <!-- DELETE -->

                                        <form
                                            action="{{ route(
                                                'admin.products.destroy',
                                                $product
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm(
                                                'តើអ្នកពិតជាចង់លុបកាហ្វេនេះមែនទេ?'
                                            )"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="w-10 h-10
                                                       rounded-xl
                                                       bg-red-50
                                                       text-red-600
                                                       flex items-center
                                                       justify-center
                                                       hover:bg-red-100
                                                       transition"
                                                title="លុប"
                                            >

                                                🗑️

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>


                        @empty

                            <!-- ================================= -->
                            <!-- EMPTY -->
                            <!-- ================================= -->

                            <tr>

                                <td
                                    colspan="7"
                                    class="px-6 py-20 text-center"
                                >

                                    <div
                                        class="w-20 h-20
                                               mx-auto
                                               rounded-3xl
                                               bg-[#f3e6d7]
                                               flex items-center
                                               justify-center
                                               text-4xl"
                                    >

                                        ☕

                                    </div>


                                    <h3
                                        class="text-xl
                                               font-extrabold
                                               mt-5"
                                    >

                                        មិនទាន់មានកាហ្វេ

                                    </h3>


                                    <p class="text-gray-500 mt-2">

                                        សូមបន្ថែមកាហ្វេថ្មីទៅក្នុងម៉ឺនុយ។

                                    </p>


                                    <a
                                        href="{{ route('admin.products.create') }}"
                                        class="inline-flex
                                               items-center
                                               gap-2
                                               mt-6
                                               bg-[#6f4e37]
                                               text-white
                                               px-6 py-3
                                               rounded-xl
                                               font-bold
                                               hover:bg-[#4b2e20]
                                               transition"
                                    >

                                        ➕
                                        បន្ថែមកាហ្វេ

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        <!-- ========================================= -->
        <!-- BOTTOM LINKS -->
        <!-- ========================================= -->

        <div
            class="flex flex-wrap
                   items-center
                   justify-center
                   gap-4
                   mt-8"
        >


            <a
                href="{{ route('admin.dashboard') }}"
                class="text-[#6f4e37]
                       font-bold
                       hover:underline"
            >

                ← ត្រឡប់ទៅ Dashboard

            </a>


            <span class="text-gray-300">
                |
            </span>


            <a
                href="{{ route('products.index') }}"
                class="text-[#6f4e37]
                       font-bold
                       hover:underline"
            >

                ☕ មើលម៉ឺនុយ

            </a>

        </div>



        <!-- Footer -->

        <div
            class="text-center
                   text-sm
                   text-gray-500
                   mt-8
                   pb-6"
        >

            © {{ date('Y') }}
            កាហ្វេ អ៊ីញ៉ុង
            • ប្រព័ន្ធគ្រប់គ្រងហាង

        </div>

    </main>

</div>

</body>
</html>