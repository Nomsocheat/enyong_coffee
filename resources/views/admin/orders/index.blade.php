<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ការកម្មង់ - Coffee Enyong</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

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

<body class="bg-stone-100 text-stone-800">

    <!-- Sidebar -->
    <aside class="fixed left-0 top-0
                  w-64 h-screen
                  bg-stone-900 text-white
                  hidden lg:block">

        <div class="p-6">

            <div class="flex items-center gap-3 mb-10">

                <div class="w-12 h-12 rounded-2xl
                            bg-gradient-to-br
                            from-amber-600
                            to-orange-500
                            flex items-center
                            justify-center
                            text-2xl">
                    ☕
                </div>

                <div>
                    <h1 class="font-extrabold text-lg">
                        Coffee Enyong
                    </h1>

                    <p class="text-xs text-stone-400">
                        ផ្ទាំងគ្រប់គ្រង
                    </p>
                </div>

            </div>


            <nav class="space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3
                          px-4 py-3 rounded-xl
                          hover:bg-stone-800
                          transition">

                    📊
                    <span>ផ្ទាំងគ្រប់គ្រង</span>

                </a>


                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center gap-3
                          px-4 py-3 rounded-xl
                          hover:bg-stone-800
                          transition">

                    ☕
                    <span>គ្រប់គ្រងកាហ្វេ</span>

                </a>


                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3
                          px-4 py-3 rounded-xl
                          bg-amber-700">

                    📦
                    <span>ការកម្មង់</span>

                </a>


                <a href="{{ route('home') }}"
                   class="flex items-center gap-3
                          px-4 py-3 rounded-xl
                          hover:bg-stone-800
                          transition">

                    🏠
                    <span>មើលគេហទំព័រ</span>

                </a>

            </nav>

        </div>

    </aside>


    <!-- Main -->
    <main class="lg:ml-64 min-h-screen">

        <!-- Header -->
        <header class="bg-white border-b border-stone-200">

            <div class="px-4 sm:px-6 lg:px-8
                        py-5
                        flex items-center
                        justify-between">

                <div>

                    <h2 class="text-2xl font-extrabold">
                        📦 ការកម្មង់
                    </h2>

                    <p class="text-sm text-stone-500 mt-1">
                        គ្រប់គ្រងការកម្មង់របស់អតិថិជន
                    </p>

                </div>

                <div class="text-sm text-stone-500">
                    សរុប {{ $orders->count() }} កម្មង់
                </div>

            </div>

        </header>


        <div class="p-4 sm:p-6 lg:p-8">

            <!-- Success -->
            @if (session('success'))

                <div class="mb-6 p-4 rounded-2xl
                            bg-green-50
                            border border-green-200
                            text-green-700">

                    ✅ {{ session('success') }}

                </div>

            @endif


            <!-- Orders -->
            <div class="bg-white rounded-3xl
                        border border-stone-200
                        shadow-sm
                        overflow-hidden">

                @if ($orders->count() > 0)

                    <div class="overflow-x-auto">

                        <table class="w-full text-left">

                            <thead class="bg-stone-50
                                          border-b border-stone-200">

                                <tr>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        លេខកម្មង់
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        អតិថិជន
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        ទូរស័ព្ទ
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        ចំនួនទំនិញ
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        តម្លៃសរុប
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        ស្ថានភាព
                                    </th>

                                    <th class="px-6 py-4 text-sm font-bold">
                                        សកម្មភាព
                                    </th>

                                </tr>

                            </thead>


                            <tbody class="divide-y divide-stone-100">

                                @foreach ($orders as $order)

                                    <tr class="hover:bg-stone-50
                                               transition">

                                        <!-- ID -->
                                        <td class="px-6 py-5">

                                            <span class="font-extrabold
                                                         text-amber-700">
                                                #{{ $order->id }}
                                            </span>

                                            <p class="text-xs text-stone-400 mt-1">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </p>

                                        </td>


                                        <!-- Customer -->
                                        <td class="px-6 py-5">

                                            <p class="font-bold">
                                                {{ $order->customer_name }}
                                            </p>

                                            <p class="text-sm text-stone-500
                                                      max-w-xs truncate">
                                                {{ $order->address }}
                                            </p>

                                        </td>


                                        <!-- Phone -->
                                        <td class="px-6 py-5">

                                            <span class="text-sm">
                                                {{ $order->phone }}
                                            </span>

                                        </td>


                                        <!-- Items -->
                                        <td class="px-6 py-5">

                                            <span class="inline-flex
                                                         px-3 py-1
                                                         rounded-full
                                                         bg-stone-100
                                                         text-sm
                                                         font-semibold">

                                                {{ $order->items->sum('quantity') }}
                                                មុខ

                                            </span>

                                        </td>


                                        <!-- Total -->
                                        <td class="px-6 py-5">

                                            <span class="font-extrabold
                                                         text-amber-700">

                                                {{ number_format($order->total) }}៛

                                            </span>

                                        </td>


                                        <!-- Status -->
                                        <td class="px-6 py-5">

                                            @if ($order->status === 'pending')

                                                <span class="inline-flex
                                                             px-3 py-1
                                                             rounded-full
                                                             bg-yellow-100
                                                             text-yellow-700
                                                             text-sm
                                                             font-semibold">
                                                    ⏳ រង់ចាំ
                                                </span>

                                            @elseif ($order->status === 'confirmed')

                                                <span class="inline-flex
                                                             px-3 py-1
                                                             rounded-full
                                                             bg-blue-100
                                                             text-blue-700
                                                             text-sm
                                                             font-semibold">
                                                    ✓ បានបញ្ជាក់
                                                </span>

                                            @elseif ($order->status === 'preparing')

                                                <span class="inline-flex
                                                             px-3 py-1
                                                             rounded-full
                                                             bg-purple-100
                                                             text-purple-700
                                                             text-sm
                                                             font-semibold">
                                                    ☕ កំពុងរៀបចំ
                                                </span>

                                            @elseif ($order->status === 'completed')

                                                <span class="inline-flex
                                                             px-3 py-1
                                                             rounded-full
                                                             bg-green-100
                                                             text-green-700
                                                             text-sm
                                                             font-semibold">
                                                    ✓ បានបញ្ចប់
                                                </span>

                                            @else

                                                <span class="inline-flex
                                                             px-3 py-1
                                                             rounded-full
                                                             bg-red-100
                                                             text-red-700
                                                             text-sm
                                                             font-semibold">
                                                    ✕ បានបោះបង់
                                                </span>

                                            @endif

                                        </td>


                                        <!-- Action -->
                                        <td class="px-6 py-5">

                                            <a href="{{ route('admin.orders.show', $order) }}"
                                               class="inline-flex
                                                      items-center
                                                      px-4 py-2
                                                      rounded-xl
                                                      bg-stone-900
                                                      hover:bg-stone-700
                                                      text-white
                                                      text-sm
                                                      font-semibold
                                                      transition">

                                                👁 មើល

                                            </a>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <!-- Empty -->
                    <div class="text-center py-20 px-6">

                        <div class="text-6xl mb-5">
                            📦
                        </div>

                        <h3 class="text-2xl font-bold">
                            មិនទាន់មានការកម្មង់
                        </h3>

                        <p class="text-stone-500 mt-2">
                            នៅពេលអតិថិជនធ្វើការកម្មង់
                            វានឹងបង្ហាញនៅទីនេះ។
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </main>

</body>
</html>