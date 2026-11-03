<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ព័ត៌មានការកម្មង់ #{{ $order->id }} - Coffee Enyong</title>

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

            <!-- Logo -->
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


            <!-- Menu -->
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
                        justify-between
                        gap-4">

                <div>

                    <h2 class="text-2xl font-extrabold">
                        📦 ការកម្មង់ #{{ $order->id }}
                    </h2>

                    <p class="text-sm text-stone-500 mt-1">
                        ព័ត៌មានលម្អិតនៃការកម្មង់
                    </p>

                </div>


                <a href="{{ route('admin.orders.index') }}"
                   class="px-4 py-2.5 rounded-xl
                          bg-stone-100
                          hover:bg-stone-200
                          font-semibold
                          transition">

                    ← ត្រឡប់

                </a>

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


            <div class="grid xl:grid-cols-3 gap-8">

                <!-- Left -->
                <div class="xl:col-span-2 space-y-8">


                    <!-- Customer -->
                    <div class="bg-white rounded-3xl
                                border border-stone-200
                                shadow-sm p-6 md:p-8">

                        <div class="flex items-center gap-3 mb-6">

                            <div class="w-11 h-11 rounded-xl
                                        bg-amber-100
                                        flex items-center
                                        justify-center
                                        text-xl">
                                👤
                            </div>

                            <div>

                                <h3 class="text-xl font-bold">
                                    ព័ត៌មានអតិថិជន
                                </h3>

                                <p class="text-sm text-stone-500">
                                    ព័ត៌មានសម្រាប់ការដឹកជញ្ជូន
                                </p>

                            </div>

                        </div>


                        <div class="grid md:grid-cols-2 gap-5">

                            <!-- Name -->
                            <div class="p-4 rounded-2xl bg-stone-50">

                                <p class="text-sm text-stone-500 mb-1">
                                    ឈ្មោះអតិថិជន
                                </p>

                                <p class="font-bold text-lg">
                                    {{ $order->customer_name }}
                                </p>

                            </div>


                            <!-- Phone -->
                            <div class="p-4 rounded-2xl bg-stone-50">

                                <p class="text-sm text-stone-500 mb-1">
                                    លេខទូរស័ព្ទ
                                </p>

                                <p class="font-bold text-lg">
                                    {{ $order->phone }}
                                </p>

                            </div>


                            <!-- Address -->
                            <div class="md:col-span-2
                                        p-4 rounded-2xl bg-stone-50">

                                <p class="text-sm text-stone-500 mb-1">
                                    អាសយដ្ឋាន
                                </p>

                                <p class="font-semibold">
                                    {{ $order->address }}
                                </p>

                            </div>


                            @if ($order->note)

                                <div class="md:col-span-2
                                            p-4 rounded-2xl
                                            bg-amber-50
                                            border border-amber-100">

                                    <p class="text-sm text-amber-700 mb-1">
                                        📝 កំណត់សម្គាល់
                                    </p>

                                    <p class="font-medium">
                                        {{ $order->note }}
                                    </p>

                                </div>

                            @endif

                        </div>

                    </div>


                    <!-- Order Items -->
                    <div class="bg-white rounded-3xl
                                border border-stone-200
                                shadow-sm overflow-hidden">

                        <div class="p-6 md:p-8
                                    border-b border-stone-200">

                            <h3 class="text-xl font-bold">
                                🧾 បញ្ជីកាហ្វេ
                            </h3>

                            <p class="text-sm text-stone-500 mt-1">
                                កាហ្វេដែលអតិថិជនបានកម្មង់
                            </p>

                        </div>


                        <div class="divide-y divide-stone-100">

                            @foreach ($order->items as $item)

                                <div class="p-5 md:p-6
                                            flex items-center
                                            justify-between
                                            gap-5">

                                    <div>

                                        <h4 class="font-bold text-lg">
                                            {{ $item->product_name }}
                                        </h4>

                                        <p class="text-sm text-stone-500 mt-1">
                                            តម្លៃមួយ៖
                                            {{ number_format($item->price) }}៛
                                        </p>

                                        <p class="text-sm text-stone-500">
                                            ចំនួន៖
                                            {{ $item->quantity }}
                                        </p>

                                    </div>


                                    <div class="text-right">

                                        <p class="font-extrabold
                                                  text-amber-700
                                                  text-lg">

                                            {{ number_format($item->subtotal) }}៛

                                        </p>

                                    </div>

                                </div>

                            @endforeach

                        </div>


                        <!-- Total -->
                        <div class="p-6
                                    bg-stone-50
                                    border-t border-stone-200">

                            <div class="flex items-center
                                        justify-between">

                                <span class="text-lg font-bold">
                                    តម្លៃសរុប
                                </span>

                                <span class="text-2xl
                                             font-extrabold
                                             text-amber-700">

                                    {{ number_format($order->total) }}៛

                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Right -->
                <div class="space-y-8">


                    <!-- Status -->
                    <div class="bg-white rounded-3xl
                                border border-stone-200
                                shadow-sm p-6">

                        <h3 class="text-xl font-bold mb-5">
                            📌 ស្ថានភាព
                        </h3>


                        <!-- Current Status -->
                        <div class="mb-6 p-4 rounded-2xl
                                    bg-stone-50">

                            <p class="text-sm text-stone-500 mb-2">
                                ស្ថានភាពបច្ចុប្បន្ន
                            </p>

                            @if ($order->status === 'pending')

                                <span class="inline-flex
                                             px-4 py-2 rounded-full
                                             bg-yellow-100
                                             text-yellow-700
                                             font-bold">
                                    ⏳ រង់ចាំ
                                </span>

                            @elseif ($order->status === 'confirmed')

                                <span class="inline-flex
                                             px-4 py-2 rounded-full
                                             bg-blue-100
                                             text-blue-700
                                             font-bold">
                                    ✓ បានបញ្ជាក់
                                </span>

                            @elseif ($order->status === 'preparing')

                                <span class="inline-flex
                                             px-4 py-2 rounded-full
                                             bg-purple-100
                                             text-purple-700
                                             font-bold">
                                    ☕ កំពុងរៀបចំ
                                </span>

                            @elseif ($order->status === 'completed')

                                <span class="inline-flex
                                             px-4 py-2 rounded-full
                                             bg-green-100
                                             text-green-700
                                             font-bold">
                                    ✓ បានបញ្ចប់
                                </span>

                            @else

                                <span class="inline-flex
                                             px-4 py-2 rounded-full
                                             bg-red-100
                                             text-red-700
                                             font-bold">
                                    ✕ បានបោះបង់
                                </span>

                            @endif

                        </div>


                        <!-- Change Status -->
                        <form
                            action="{{ route('admin.orders.status', $order) }}"
                            method="POST"
                        >

                            @csrf
                            @method('PUT')

                            <label
                                for="status"
                                class="block font-semibold mb-2"
                            >
                                ប្តូរស្ថានភាព
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="w-full px-4 py-3
                                       rounded-xl
                                       border border-stone-300
                                       bg-white
                                       outline-none
                                       focus:border-amber-500
                                       focus:ring-2
                                       focus:ring-amber-200"
                            >

                                <option value="pending"
                                    {{ $order->status === 'pending' ? 'selected' : '' }}>
                                    ⏳ រង់ចាំ
                                </option>

                                <option value="confirmed"
                                    {{ $order->status === 'confirmed' ? 'selected' : '' }}>
                                    ✓ បានបញ្ជាក់
                                </option>

                                <option value="preparing"
                                    {{ $order->status === 'preparing' ? 'selected' : '' }}>
                                    ☕ កំពុងរៀបចំ
                                </option>

                                <option value="completed"
                                    {{ $order->status === 'completed' ? 'selected' : '' }}>
                                    ✓ បានបញ្ចប់
                                </option>

                                <option value="cancelled"
                                    {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                                    ✕ បានបោះបង់
                                </option>

                            </select>


                            <button
                                type="submit"
                                class="w-full mt-4
                                       py-3.5 rounded-xl
                                       bg-stone-900
                                       hover:bg-stone-700
                                       text-white
                                       font-bold
                                       transition"
                            >
                                💾 រក្សាទុកស្ថានភាព
                            </button>

                        </form>

                    </div>


                    <!-- Order Info -->
                    <div class="bg-white rounded-3xl
                                border border-stone-200
                                shadow-sm p-6">

                        <h3 class="text-xl font-bold mb-5">
                            ℹ️ ព័ត៌មាន Order
                        </h3>


                        <div class="space-y-4">

                            <div class="flex justify-between gap-4">

                                <span class="text-stone-500">
                                    លេខកម្មង់
                                </span>

                                <span class="font-extrabold
                                             text-amber-700">
                                    #{{ $order->id }}
                                </span>

                            </div>


                            <div class="flex justify-between gap-4">

                                <span class="text-stone-500">
                                    ថ្ងៃកម្មង់
                                </span>

                                <span class="font-semibold text-right">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </span>

                            </div>


                            <div class="flex justify-between gap-4">

                                <span class="text-stone-500">
                                    ម៉ោង
                                </span>

                                <span class="font-semibold">
                                    {{ $order->created_at->format('H:i') }}
                                </span>

                            </div>


                            <div class="flex justify-between gap-4">

                                <span class="text-stone-500">
                                    ចំនួនទំនិញ
                                </span>

                                <span class="font-semibold">
                                    {{ $order->items->sum('quantity') }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

</body>
</html>