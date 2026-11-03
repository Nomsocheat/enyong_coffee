<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ព័ត៌មានអតិថិជន - Coffee Enyong</title>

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

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-[#4b2e20] text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-4">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h1 class="text-2xl font-bold">
                        ☕ Coffee Enyong
                    </h1>

                    <p class="text-sm text-orange-100">
                        ព័ត៌មានលម្អិតអតិថិជន
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">

                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg transition"
                    >
                        🏠 ផ្ទាំងគ្រប់គ្រង
                    </a>

                    <a
                        href="{{ route('admin.customers.index') }}"
                        class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg transition"
                    >
                        👥 អតិថិជន
                    </a>

                    <a
                        href="{{ route('admin.orders.index') }}"
                        class="px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg transition"
                    >
                        🧾 ការកម្មង់
                    </a>

                </div>

            </div>

        </div>
    </nav>


    <!-- Main -->
    <main class="max-w-7xl mx-auto px-6 py-8">

        <!-- Back -->
        <div class="mb-6">

            <a
                href="{{ route('admin.customers.index') }}"
                class="inline-flex items-center gap-2 text-[#6f4e37] hover:text-[#4b2e20] font-semibold"
            >
                ← ត្រឡប់ទៅបញ្ជីអតិថិជន
            </a>

        </div>


        <!-- Page Title -->
        <div class="mb-8">

            <h2 class="text-3xl font-bold text-gray-800">
                👤 ព័ត៌មានអតិថិជន
            </h2>

            <p class="text-gray-500 mt-2">
                ព័ត៌មាន និងប្រវត្តិការកម្មង់របស់អតិថិជន
            </p>

        </div>


        <!-- Customer Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">

            <!-- Profile Card -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">

                <div class="flex items-center gap-4 mb-6">

                    <div class="w-16 h-16 rounded-full bg-[#6f4e37] text-white flex items-center justify-center text-3xl">
                        👤
                    </div>

                    <div>

                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ $customer->customer_name }}
                        </h3>

                        <p class="text-gray-500">
                            អតិថិជន Coffee Enyong
                        </p>

                    </div>

                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- Name -->
                    <div class="bg-gray-50 rounded-xl p-4">

                        <p class="text-sm text-gray-500 mb-1">
                            ឈ្មោះអតិថិជន
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $customer->customer_name }}
                        </p>

                    </div>


                    <!-- Phone -->
                    <div class="bg-gray-50 rounded-xl p-4">

                        <p class="text-sm text-gray-500 mb-1">
                            លេខទូរស័ព្ទ
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $customer->phone }}
                        </p>

                    </div>


                    <!-- Address -->
                    <div class="bg-gray-50 rounded-xl p-4 md:col-span-2">

                        <p class="text-sm text-gray-500 mb-1">
                            អាសយដ្ឋាន
                        </p>

                        <p class="font-semibold text-gray-800">
                            {{ $customer->address }}
                        </p>

                    </div>

                </div>

            </div>


            <!-- Statistics -->
            <div class="space-y-6">

                <!-- Orders -->
                <div class="bg-white rounded-2xl shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-gray-500 text-sm">
                                ការកម្មង់សរុប
                            </p>

                            <p class="text-3xl font-bold text-[#6f4e37] mt-2">
                                {{ $totalOrders }}
                            </p>

                        </div>

                        <div class="w-14 h-14 rounded-xl bg-orange-100 flex items-center justify-center text-2xl">
                            🧾
                        </div>

                    </div>

                </div>


                <!-- Total Spent -->
                <div class="bg-white rounded-2xl shadow-sm p-6">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-gray-500 text-sm">
                                ចំណាយសរុប
                            </p>

                            <p class="text-2xl font-bold text-green-600 mt-2">
                                ${{ number_format((float) $totalSpent, 2) }}
                            </p>

                        </div>

                        <div class="w-14 h-14 rounded-xl bg-green-100 flex items-center justify-center text-2xl">
                            💰
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Order History -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

            <div class="p-6 border-b">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">

                    <div>

                        <h3 class="text-xl font-bold text-gray-800">
                            🧾 ប្រវត្តិការកម្មង់
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            ការកម្មង់ទាំងអស់របស់អតិថិជន
                        </p>

                    </div>

                    <span class="px-4 py-2 bg-orange-100 text-[#6f4e37] rounded-full font-semibold">
                        {{ $totalOrders }} ការកម្មង់
                    </span>

                </div>

            </div>


            @if($orders->count() > 0)

                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-gray-50">

                            <tr>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    លេខការកម្មង់
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    ទំនិញ
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    ចំនួន
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    តម្លៃសរុប
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    ស្ថានភាព
                                </th>

                                <th class="px-6 py-4 text-left text-sm font-bold text-gray-600">
                                    កាលបរិច្ឆេទ
                                </th>

                                <th class="px-6 py-4 text-center text-sm font-bold text-gray-600">
                                    សកម្មភាព
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y">

                            @foreach($orders as $order)

                                <tr class="hover:bg-gray-50 transition">

                                    <!-- Order ID -->
                                    <td class="px-6 py-5">

                                        <span class="font-bold text-[#6f4e37]">
                                            #{{ $order->id }}
                                        </span>

                                    </td>


                                    <!-- Products -->
                                    <td class="px-6 py-5">

                                        <div class="space-y-1">

                                            @foreach($order->items as $item)

                                                <div class="text-sm text-gray-700">
                                                    ☕ {{ $item->product_name }}
                                                </div>

                                            @endforeach

                                        </div>

                                    </td>


                                    <!-- Quantity -->
                                    <td class="px-6 py-5">

                                        <span class="font-semibold text-gray-700">
                                            {{ $order->items->sum('quantity') }}
                                        </span>

                                    </td>


                                    <!-- Total -->
                                    <td class="px-6 py-5">

                                        <span class="font-bold text-green-600">
                                            ${{ number_format((float) $order->total, 2) }}
                                        </span>

                                    </td>


                                    <!-- Status -->
                                    <td class="px-6 py-5">

                                        @if($order->status === 'pending')

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700">
                                                ⏳ កំពុងរង់ចាំ
                                            </span>

                                        @elseif($order->status === 'confirmed')

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                                ✓ បានបញ្ជាក់
                                            </span>

                                        @elseif($order->status === 'preparing')

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                                                ☕ កំពុងរៀបចំ
                                            </span>

                                        @elseif($order->status === 'completed')

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                                ✓ បានបញ្ចប់
                                            </span>

                                        @elseif($order->status === 'cancelled')

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                ✕ បានបោះបង់
                                            </span>

                                        @else

                                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                                {{ $order->status }}
                                            </span>

                                        @endif

                                    </td>


                                    <!-- Date -->
                                    <td class="px-6 py-5">

                                        <div class="text-sm text-gray-700">
                                            {{ $order->created_at->format('d/m/Y') }}
                                        </div>

                                        <div class="text-xs text-gray-400">
                                            {{ $order->created_at->format('H:i') }}
                                        </div>

                                    </td>


                                    <!-- Action -->
                                    <td class="px-6 py-5 text-center">

                                        <a
                                            href="{{ route('admin.orders.show', $order) }}"
                                            class="inline-flex items-center gap-1 px-4 py-2 bg-[#6f4e37] hover:bg-[#4b2e20] text-white rounded-lg text-sm font-semibold transition"
                                        >
                                            👁️ មើល
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="py-16 text-center">

                    <div class="text-6xl mb-4">
                        🧾
                    </div>

                    <h3 class="text-xl font-bold text-gray-700">
                        មិនទាន់មានការកម្មង់
                    </h3>

                    <p class="text-gray-500 mt-2">
                        អតិថិជននេះមិនទាន់មានប្រវត្តិការកម្មង់ទេ។
                    </p>

                </div>

            @endif

        </div>


        <!-- Bottom Buttons -->
        <div class="mt-8 flex flex-wrap gap-3">

            <a
                href="{{ route('admin.customers.index') }}"
                class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-xl font-semibold transition"
            >
                ← បញ្ជីអតិថិជន
            </a>

            <a
                href="{{ route('admin.orders.index') }}"
                class="px-6 py-3 bg-[#6f4e37] hover:bg-[#4b2e20] text-white rounded-xl font-semibold transition"
            >
                🧾 មើលការកម្មង់ទាំងអស់
            </a>

        </div>

    </main>

</body>

</html>