<!DOCTYPE html>
<html lang="km">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        អតិថិជន | កាហ្វេ អ៊ីញ៉ុង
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

    </style>

</head>


<body class="bg-[#f8f3ed] text-[#3b2418]">


<div class="min-h-screen">


    <!-- ================================================= -->
    <!-- NAVBAR -->
    <!-- ================================================= -->

    <nav class="bg-[#3b2418] text-white shadow-lg">

        <div
            class="max-w-7xl
                   mx-auto
                   px-6
                   py-4
                   flex
                   items-center
                   justify-between"
        >


            <a
                href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3"
            >

                <div
                    class="w-12
                           h-12
                           rounded-2xl
                           bg-[#8b5e3c]
                           flex
                           items-center
                           justify-center
                           text-2xl"
                >
                    ☕
                </div>


                <div>

                    <h1 class="font-extrabold text-xl">
                        កាហ្វេ អ៊ីញ៉ុង
                    </h1>

                    <p class="text-xs text-[#d9c5b5]">
                        ប្រព័ន្ធគ្រប់គ្រង
                    </p>

                </div>

            </a>


            <div class="flex items-center gap-3">

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="hidden md:inline-flex
                           bg-white/10
                           px-5
                           py-3
                           rounded-xl
                           font-bold
                           hover:bg-white/20
                           transition"
                >
                    🧾 ការកម្មង់
                </a>


                <a
                    href="{{ route('admin.dashboard') }}"
                    class="bg-[#6f4e37]
                           px-5
                           py-3
                           rounded-xl
                           font-bold
                           hover:bg-[#8b5e3c]
                           transition"
                >

                    📊 ផ្ទាំងគ្រប់គ្រង

                </a>

            </div>

        </div>

    </nav>



    <!-- ================================================= -->
    <!-- CONTENT -->
    <!-- ================================================= -->

    <main
        class="max-w-7xl
               mx-auto
               px-6
               py-10"
    >


        <!-- HEADER -->

        <div
            class="flex
                   flex-col
                   md:flex-row
                   md:items-center
                   md:justify-between
                   gap-4
                   mb-8"
        >

            <div>

                <p class="text-gray-500">
                    ប្រព័ន្ធគ្រប់គ្រង
                </p>

                <h2
                    class="text-3xl
                           font-extrabold
                           mt-1"
                >
                    👥 អតិថិជន
                </h2>

                <p class="text-gray-500 mt-2">
                    បញ្ជីអតិថិជនដែលបានធ្វើការកម្មង់
                </p>

            </div>


            <div
                class="bg-white
                       rounded-2xl
                       px-6
                       py-4
                       shadow-sm"
            >

                <p class="text-sm text-gray-500">
                    អតិថិជនសរុប
                </p>

                <p
                    class="text-2xl
                           font-extrabold
                           text-[#6f4e37]"
                >
                    {{ $customers->count() }}
                </p>

            </div>

        </div>



        <!-- SUCCESS MESSAGE -->

        @if(session('success'))

            <div
                class="mb-6
                       bg-green-100
                       border
                       border-green-200
                       text-green-700
                       px-5
                       py-4
                       rounded-2xl"
            >

                ✓ {{ session('success') }}

            </div>

        @endif



        <!-- ERROR MESSAGE -->

        @if(session('error'))

            <div
                class="mb-6
                       bg-red-100
                       border
                       border-red-200
                       text-red-700
                       px-5
                       py-4
                       rounded-2xl"
            >

                ✕ {{ session('error') }}

            </div>

        @endif



        <!-- CUSTOMER TABLE -->

        <div
            class="bg-white
                   rounded-3xl
                   shadow-sm
                   overflow-hidden"
        >

            <div class="overflow-x-auto">

                <table class="w-full">


                    <!-- TABLE HEADER -->

                    <thead class="bg-[#faf7f3]">

                        <tr
                            class="text-left
                                   text-gray-500
                                   text-sm"
                        >

                            <th class="px-6 py-4">
                                អតិថិជន
                            </th>

                            <th class="px-6 py-4">
                                លេខទូរស័ព្ទ
                            </th>

                            <th class="px-6 py-4">
                                អាសយដ្ឋាន
                            </th>

                            <th class="px-6 py-4">
                                ចំនួនការកម្មង់
                            </th>

                            <th class="px-6 py-4">
                                ចំណាយសរុប
                            </th>

                            <th class="px-6 py-4 text-center">
                                សកម្មភាព
                            </th>

                        </tr>

                    </thead>



                    <!-- TABLE BODY -->

                    <tbody>


                        @forelse($customers as $customer)


                            <tr
                                class="border-t
                                       hover:bg-[#fffaf3]
                                       transition"
                            >


                                <!-- NAME -->

                                <td class="px-6 py-5">

                                    <div class="flex items-center gap-3">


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
                                            👤
                                        </div>


                                        <div>

                                            <p class="font-bold">
                                                {{ $customer->customer_name }}
                                            </p>

                                            <p class="text-xs text-gray-400">
                                                អតិថិជន
                                            </p>

                                        </div>

                                    </div>

                                </td>



                                <!-- PHONE -->

                                <td class="px-6 py-5">

                                    <span class="font-medium">
                                        📞 {{ $customer->phone }}
                                    </span>

                                </td>



                                <!-- ADDRESS -->

                                <td class="px-6 py-5">

                                    <span class="text-gray-600">
                                        📍 {{ $customer->address }}
                                    </span>

                                </td>



                                <!-- ORDERS -->

                                <td class="px-6 py-5">

                                    <span
                                        class="bg-blue-100
                                               text-blue-700
                                               px-3
                                               py-2
                                               rounded-full
                                               text-sm
                                               font-bold"
                                    >

                                        {{ $customer->total_orders }}

                                        ដង

                                    </span>

                                </td>



                                <!-- TOTAL -->

                                <td
                                    class="px-6
                                           py-5
                                           font-extrabold
                                           text-[#8b5e3c]"
                                >

                                    {{ number_format($customer->total_spent) }}៛

                                </td>



                                <!-- ACTION -->

                                <td class="px-6 py-5">

                                    <div
                                        class="flex
                                               justify-center
                                               items-center"
                                    >

                                        <a
                                            href="{{ route('admin.customers.show', ['phone' => $customer->phone]) }}"
                                            class="inline-flex
                                                   items-center
                                                   gap-2
                                                   bg-[#6f4e37]
                                                   text-white
                                                   px-4
                                                   py-2
                                                   rounded-xl
                                                   font-bold
                                                   text-sm
                                                   hover:bg-[#4b2e20]
                                                   transition
                                                   shadow-sm"
                                        >

                                            👁️
                                            មើលព័ត៌មាន

                                        </a>

                                    </div>

                                </td>


                            </tr>


                        @empty


                            <tr>

                                <td
                                    colspan="6"
                                    class="px-6
                                           py-20
                                           text-center"
                                >

                                    <div class="text-6xl">
                                        👥
                                    </div>


                                    <h3
                                        class="text-xl
                                               font-extrabold
                                               mt-4"
                                    >
                                        មិនទាន់មានអតិថិជន
                                    </h3>


                                    <p
                                        class="text-gray-500
                                               mt-2"
                                    >
                                        នៅពេលមានការកម្មង់
                                        អតិថិជននឹងបង្ហាញនៅទីនេះ។
                                    </p>


                                    <a
                                        href="{{ route('products.index') }}"
                                        class="inline-flex
                                               mt-6
                                               bg-[#6f4e37]
                                               text-white
                                               px-5
                                               py-3
                                               rounded-xl
                                               font-bold
                                               hover:bg-[#4b2e20]
                                               transition"
                                    >

                                        ☕ ទៅកាន់ម៉ឺនុយ

                                    </a>

                                </td>

                            </tr>


                        @endforelse


                    </tbody>

                </table>

            </div>

        </div>



        <!-- BACK BUTTONS -->

        <div
            class="mt-6
                   flex
                   flex-wrap
                   gap-3"
        >

            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex
                       items-center
                       gap-2
                       bg-[#6f4e37]
                       text-white
                       px-5
                       py-3
                       rounded-xl
                       font-bold
                       hover:bg-[#4b2e20]
                       transition"
            >

                ← ត្រឡប់ទៅ Dashboard

            </a>


            <a
                href="{{ route('admin.orders.index') }}"
                class="inline-flex
                       items-center
                       gap-2
                       bg-white
                       text-[#6f4e37]
                       px-5
                       py-3
                       rounded-xl
                       font-bold
                       border
                       border-[#ead8c5]
                       hover:bg-[#faf7f3]
                       transition"
            >

                🧾 មើលការកម្មង់

            </a>

        </div>


    </main>

</div>


</body>

</html>