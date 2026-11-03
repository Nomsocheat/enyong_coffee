<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>បញ្ជាទិញ - Coffee Enyong</title>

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

<body class="bg-stone-50 text-stone-800">

    <!-- Navbar -->
    <nav class="bg-white border-b border-stone-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="h-20 flex items-center justify-between">

                <!-- Logo -->
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-2xl
                                bg-gradient-to-br from-amber-700 to-orange-500
                                flex items-center justify-center
                                text-2xl shadow-lg">
                        ☕
                    </div>

                    <div>
                        <h1 class="text-xl font-extrabold text-stone-800">
                            Coffee Enyong
                        </h1>

                        <p class="text-xs text-stone-500">
                            កាហ្វេឆ្ងាញ់ សម្រាប់អ្នក
                        </p>
                    </div>

                </a>

                <!-- Back Menu -->
                <a href="{{ route('products.index') }}"
                   class="px-5 py-2.5 rounded-xl
                          bg-stone-100 hover:bg-stone-200
                          text-stone-700 font-semibold
                          transition">

                    ← បន្តជ្រើសរើស
                </a>

            </div>

        </div>
    </nav>


    <!-- Main -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Title -->
        <div class="mb-8">

            <p class="text-amber-600 font-bold mb-2">
                🛒 ការកម្មង់
            </p>

            <h2 class="text-3xl md:text-4xl font-extrabold text-stone-900">
                បញ្ជាក់ការកម្មង់របស់អ្នក
            </h2>

            <p class="text-stone-500 mt-2">
                សូមបំពេញព័ត៌មានខាងក្រោម ដើម្បីបញ្ចប់ការកម្មង់
            </p>

        </div>


        <div class="grid lg:grid-cols-3 gap-8">

            <!-- Customer Information -->
            <div class="lg:col-span-2">

                <div class="bg-white rounded-3xl shadow-sm
                            border border-stone-200 p-6 md:p-8">

                    <div class="flex items-center gap-3 mb-7">

                        <div class="w-11 h-11 rounded-xl
                                    bg-amber-100
                                    flex items-center justify-center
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


                    <!-- Errors -->
                    @if ($errors->any())

                        <div class="mb-6 p-4 rounded-2xl
                                    bg-red-50 border border-red-200">

                            <div class="font-bold text-red-700 mb-2">
                                សូមពិនិត្យព័ត៌មានខាងក្រោម
                            </div>

                            <ul class="list-disc list-inside
                                       text-red-600 text-sm space-y-1">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- Form -->
                    <form
                        action="{{ route('checkout.store') }}"
                        method="POST"
                        class="space-y-6"
                    >

                        @csrf


                        <!-- Name -->
                        <div>

                            <label
                                for="customer_name"
                                class="block font-semibold mb-2"
                            >
                                ឈ្មោះអតិថិជន
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                id="customer_name"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="បញ្ចូលឈ្មោះរបស់អ្នក"
                                required
                                class="w-full px-4 py-3.5
                                       rounded-xl
                                       border border-stone-300
                                       focus:border-amber-500
                                       focus:ring-2
                                       focus:ring-amber-200
                                       outline-none
                                       transition"
                            >

                        </div>


                        <!-- Phone -->
                        <div>

                            <label
                                for="phone"
                                class="block font-semibold mb-2"
                            >
                                លេខទូរស័ព្ទ
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="ឧ. 012 345 678"
                                required
                                class="w-full px-4 py-3.5
                                       rounded-xl
                                       border border-stone-300
                                       focus:border-amber-500
                                       focus:ring-2
                                       focus:ring-amber-200
                                       outline-none
                                       transition"
                            >

                        </div>


                        <!-- Address -->
                        <div>

                            <label
                                for="address"
                                class="block font-semibold mb-2"
                            >
                                អាសយដ្ឋានដឹកជញ្ជូន
                                <span class="text-red-500">*</span>
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="4"
                                placeholder="បញ្ចូលអាសយដ្ឋានសម្រាប់ដឹកជញ្ជូន"
                                required
                                class="w-full px-4 py-3.5
                                       rounded-xl
                                       border border-stone-300
                                       focus:border-amber-500
                                       focus:ring-2
                                       focus:ring-amber-200
                                       outline-none
                                       transition resize-none"
                            >{{ old('address') }}</textarea>

                        </div>


                        <!-- Note -->
                        <div>

                            <label
                                for="note"
                                class="block font-semibold mb-2"
                            >
                                កំណត់សម្គាល់
                                <span class="text-stone-400 text-sm">
                                    (មិនចាំបាច់)
                                </span>
                            </label>

                            <textarea
                                id="note"
                                name="note"
                                rows="3"
                                placeholder="ឧ. សូមទុកនៅមុខផ្ទះ..."
                                class="w-full px-4 py-3.5
                                       rounded-xl
                                       border border-stone-300
                                       focus:border-amber-500
                                       focus:ring-2
                                       focus:ring-amber-200
                                       outline-none
                                       transition resize-none"
                            >{{ old('note') }}</textarea>

                        </div>


                        <!-- Submit -->
                        <button
                            type="submit"
                            class="w-full py-4 rounded-2xl
                                   bg-gradient-to-r
                                   from-amber-700
                                   to-orange-500
                                   hover:from-amber-800
                                   hover:to-orange-600
                                   text-white
                                   font-bold
                                   text-lg
                                   shadow-lg
                                   hover:shadow-xl
                                   transition
                                   transform hover:-translate-y-0.5"
                        >
                            ☕ បញ្ជាក់ការកម្មង់
                        </button>

                    </form>

                </div>

            </div>


            <!-- Order Summary -->
            <div>

                <div class="bg-white rounded-3xl
                            shadow-sm
                            border border-stone-200
                            p-6
                            sticky top-28">

                    <h3 class="text-xl font-bold mb-6">
                        🧾 សង្ខេបការកម្មង់
                    </h3>


                    <!-- Products -->
                    <div class="space-y-4">

                        @foreach ($cart as $item)

                            <div class="flex gap-3
                                        pb-4
                                        border-b border-stone-100">

                                <!-- Image -->
                                <div class="w-16 h-16
                                            rounded-xl
                                            overflow-hidden
                                            bg-stone-100
                                            flex-shrink-0">

                                    @if (!empty($item['image_url']))

                                        <img
                                            src="{{ $item['image_url'] }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-full h-full object-cover"
                                        >

                                    @elseif (!empty($item['image']))

                                        @if (
                                            str_starts_with($item['image'], 'http://') ||
                                            str_starts_with($item['image'], 'https://')
                                        )

                                            <img
                                                src="{{ $item['image'] }}"
                                                alt="{{ $item['name'] }}"
                                                class="w-full h-full object-cover"
                                            >

                                        @else

                                            <img
                                                src="{{ asset('storage/' . $item['image']) }}"
                                                alt="{{ $item['name'] }}"
                                                class="w-full h-full object-cover"
                                            >

                                        @endif

                                    @else

                                        <div class="w-full h-full
                                                    flex items-center
                                                    justify-center
                                                    text-2xl">
                                            ☕
                                        </div>

                                    @endif

                                </div>


                                <!-- Product Info -->
                                <div class="flex-1 min-w-0">

                                    <h4 class="font-bold truncate">
                                        {{ $item['name'] }}
                                    </h4>

                                    <p class="text-sm text-stone-500">
                                        {{ $item['quantity'] }} ×
                                        {{ number_format($item['price']) }}៛
                                    </p>

                                    <p class="font-bold text-amber-700 mt-1">
                                        {{ number_format(
                                            $item['price'] * $item['quantity']
                                        ) }}៛
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    <!-- Total -->
                    <div class="mt-6 pt-5
                                border-t-2 border-dashed
                                border-stone-200">

                        <div class="flex items-center
                                    justify-between">

                            <span class="text-lg font-semibold">
                                សរុប
                            </span>

                            <span class="text-2xl font-extrabold
                                         text-amber-700">
                                {{ number_format($total) }}៛
                            </span>

                        </div>

                    </div>


                    <!-- Notice -->
                    <div class="mt-6 p-4 rounded-2xl
                                bg-amber-50
                                border border-amber-100">

                        <p class="text-sm text-amber-800">
                            ☕ សូមពិនិត្យព័ត៌មានរបស់អ្នកឱ្យបានត្រឹមត្រូវ
                            មុនពេលបញ្ជាក់ការកម្មង់។
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </main>


    <!-- Footer -->
    <footer class="mt-10 bg-stone-900 text-stone-300">

        <div class="max-w-7xl mx-auto px-4 py-8 text-center">

            <p class="font-semibold text-white">
                ☕ Coffee Enyong
            </p>

            <p class="text-sm mt-2">
                កាហ្វេល្អ រសជាតិល្អ សម្រាប់ថ្ងៃរបស់អ្នក
            </p>

        </div>

    </footer>

</body>
</html>