```blade
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>បង្កើតគណនី - Coffee Enyong</title>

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

<body class="min-h-screen bg-[#f8f3ed]">

    <div class="min-h-screen flex items-center justify-center px-4 py-10">

        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="text-center mb-7">

                <a href="{{ route('home') }}"
                   class="inline-flex items-center justify-center
                          w-24 h-24 rounded-full
                          bg-[#6f3f1b] shadow-xl
                          hover:scale-105 transition">

                    <span class="text-5xl">☕</span>

                </a>

                <h1 class="text-3xl font-extrabold text-[#4b2714] mt-5">
                    Coffee Enyong
                </h1>

                <p class="text-gray-500 mt-2">
                    បង្កើតគណនីថ្មីរបស់អ្នក
                </p>

            </div>


            <!-- Register Card -->
            <div class="bg-white rounded-3xl shadow-xl p-7">

                <!-- Errors -->
                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4">

                        <ul class="text-sm text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif


                <form method="POST" action="{{ route('register') }}">

                    @csrf

                    <!-- Name -->
                    <div class="mb-5">

                        <label
                            for="name"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            ឈ្មោះ
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="បញ្ចូលឈ្មោះរបស់អ្នក"

                            class="w-full px-4 py-3 rounded-xl
                                   border border-gray-300
                                   focus:outline-none
                                   focus:ring-2 focus:ring-[#6f3f1b]
                                   focus:border-[#6f3f1b]"
                        >

                        @error('name')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Email -->
                    <div class="mb-5">

                        <label
                            for="email"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            អ៊ីមែល
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="example@gmail.com"

                            class="w-full px-4 py-3 rounded-xl
                                   border border-gray-300
                                   focus:outline-none
                                   focus:ring-2 focus:ring-[#6f3f1b]
                                   focus:border-[#6f3f1b]"
                        >

                        @error('email')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Password -->
                    <div class="mb-5">

                        <label
                            for="password"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            ពាក្យសម្ងាត់
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="បញ្ចូលពាក្យសម្ងាត់"

                            class="w-full px-4 py-3 rounded-xl
                                   border border-gray-300
                                   focus:outline-none
                                   focus:ring-2 focus:ring-[#6f3f1b]
                                   focus:border-[#6f3f1b]"
                        >

                        @error('password')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- Confirm Password -->
                    <div class="mb-6">

                        <label
                            for="password_confirmation"
                            class="block text-sm font-semibold text-gray-700 mb-2">
                            បញ្ជាក់ពាក្យសម្ងាត់
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            placeholder="បញ្ចូលពាក្យសម្ងាត់ម្ដងទៀត"

                            class="w-full px-4 py-3 rounded-xl
                                   border border-gray-300
                                   focus:outline-none
                                   focus:ring-2 focus:ring-[#6f3f1b]
                                   focus:border-[#6f3f1b]"
                        >

                    </div>


                    <!-- Register Button -->
                    <button
                        type="submit"
                        class="w-full py-3.5 rounded-xl
                               bg-[#6f3f1b]
                               text-white font-bold
                               hover:bg-[#542d14]
                               transition shadow-lg">

                        ☕ បង្កើតគណនី

                    </button>

                </form>


                <!-- Login -->
                <div class="text-center mt-6 pt-6 border-t">

                    <p class="text-gray-500 text-sm">
                        មានគណនីរួចហើយ?
                    </p>

                    <a
                        href="{{ route('login') }}"
                        class="inline-block mt-2
                               text-[#6f3f1b]
                               font-bold
                               hover:underline">

                        ចូលគណនី →

                    </a>

                </div>

            </div>


            <!-- Back Home -->
            <div class="text-center mt-6">

                <a
                    href="{{ route('home') }}"
                    class="text-gray-500 hover:text-[#6f3f1b] text-sm">

                    ← ត្រឡប់ទៅទំព័រដើម

                </a>

            </div>

        </div>

    </div>

</body>
</html>
```
