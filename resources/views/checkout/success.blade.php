<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>កម្មង់បានជោគជ័យ - Coffee Enyong</title>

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

<body class="min-h-screen bg-stone-50">

    <!-- Navbar -->
    <nav class="bg-white border-b border-stone-200">

        <div class="max-w-6xl mx-auto px-4">

            <div class="h-20 flex items-center justify-center">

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
                            កាហ្វេល្អ សម្រាប់អ្នក
                        </p>
                    </div>

                </a>

            </div>

        </div>

    </nav>


    <!-- Success -->
    <main class="max-w-3xl mx-auto px-4 py-12">

        <div class="bg-white rounded-3xl
                    border border-stone-200
                    shadow-sm
                    overflow-hidden">

            <!-- Header -->
            <div class="text-center px-6 py-10
                        bg-gradient-to-br
                        from-amber-50
                        to-orange-50">

                <div class="w-24 h-24 mx-auto
                            rounded-full
                            bg-green-100
                            flex items-center
                            justify-center
                            text-5xl
                            mb-6">
                    ✓
                </div>

                <h2 class="text-3xl md:text-4xl
                           font-extrabold
                           text-stone-900">
                    កម្មង់បានជោគជ័យ!
                </h2>

                <p class="text-stone-600 mt-3">
                    សូមអរគុណសម្រាប់ការកម្មង់ពី Coffee Enyong ☕
                </p>

            </div>


            <!-- Order Information -->
            <div class="p-6 md:p-8">

                <div class="text-center mb-7">

                    <p class="text-sm text-stone-500">
                        លេខកម្មង់របស់អ្នក
                    </p>

                    <div class="inline-flex items-center
                                mt-2 px-5 py-3
                                rounded-xl
                                bg-amber-50
                                border border-amber-200">

                        <span class="text-2xl font-extrabold
                                     text-amber-700">
                            #{{ $order->id }}
                        </span>

                    </div>

                </div>


                <!-- Customer -->
                <div class="rounded-2xl
                            bg-stone-50
                            p-5
                            space-y-4">

                    <h3 class="font-bold text-lg mb-4">
                        👤 ព័ត៌មានអតិថិជន
                    </h3>

                    <div class="flex justify-between gap-4">
                        <span class="text-stone-500">
                            ឈ្មោះ
                        </span>

                        <span class="font-semibold text-right">
                            {{ $order->customer_name }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-stone-500">
                            លេខទូរស័ព្ទ
                        </span>

                        <span class="font-semibold text-right">
                            {{ $order->phone }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4">
                        <span class="text-stone-500">
                            អាសយដ្ឋាន
                        </span>

                        <span class="font-semibold text-right max-w-xs">
                            {{ $order->address }}
                        </span>
                    </div>

                </div>


                <!-- Items -->
                <div class="mt-6">

                    <h3 class="font-bold text-lg mb-4">
                        🧾 បញ្ជីកាហ្វេដែលបានកម្មង់
                    </h3>

                    <div class="space-y-3">

                        @foreach ($order->items as $item)

                            <div class="flex items-center
                                        justify-between
                                        gap-4
                                        p-4
                                        rounded-2xl
                                        border border-stone-100">

                                <div class="min-w-0">

                                    <p class="font-semibold">
                                        {{ $item->product_name }}
                                    </p>

                                    <p class="text-sm text-stone-500 mt-1">
                                        {{ $item->quantity }}
                                        ×
                                        {{ number_format($item->price) }}៛
                                    </p>

                                </div>

                                <p class="font-bold
                                          text-amber-700
                                          whitespace-nowrap">
                                    {{ number_format($item->subtotal) }}៛
                                </p>

                            </div>

                        @endforeach

                    </div>

                </div>


                <!-- Total -->
                <div class="mt-6 pt-6
                            border-t-2 border-dashed
                            border-stone-200">

                    <div class="flex items-center
                                justify-between">

                        <span class="text-lg font-bold">
                            តម្លៃសរុប
                        </span>

                        <span class="text-2xl font-extrabold
                                     text-amber-700">
                            {{ number_format($order->total) }}៛
                        </span>

                    </div>

                </div>


                <!-- Status -->
                <div class="mt-6 p-4 rounded-2xl
                            bg-yellow-50
                            border border-yellow-200">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-full
                                    bg-yellow-100
                                    flex items-center
                                    justify-center">
                            ⏳
                        </div>

                        <div>

                            <p class="font-bold text-yellow-800">
                                កំពុងរង់ចាំការបញ្ជាក់
                            </p>

                            <p class="text-sm text-yellow-700">
                                ហាងនឹងពិនិត្យ និងបញ្ជាក់ការកម្មង់របស់អ្នក។
                            </p>

                        </div>

                    </div>

                </div>


                <!-- Buttons -->
                <div class="grid sm:grid-cols-2
                            gap-4 mt-8">

                    <a href="{{ route('products.index') }}"
                       class="flex items-center
                              justify-center
                              py-3.5
                              rounded-xl
                              bg-stone-100
                              hover:bg-stone-200
                              text-stone-700
                              font-bold
                              transition">

                        ☕ បន្តជ្រើសរើសកាហ្វេ

                    </a>

                    <a href="{{ route('home') }}"
                       class="flex items-center
                              justify-center
                              py-3.5
                              rounded-xl
                              bg-gradient-to-r
                              from-amber-700
                              to-orange-500
                              hover:from-amber-800
                              hover:to-orange-600
                              text-white
                              font-bold
                              transition
                              shadow-lg">

                        🏠 ទំព័រដើម

                    </a>

                </div>

            </div>

        </div>

    </main>


    <!-- Footer -->
    <footer class="text-center py-8 text-stone-500 text-sm">

        <p>
            © {{ date('Y') }} Coffee Enyong
        </p>

    </footer>

</body>
</html>