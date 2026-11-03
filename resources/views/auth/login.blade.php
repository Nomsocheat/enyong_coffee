<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Coffee Enyong</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#f7ead8] flex items-center justify-center p-5">

    <!-- Login Card -->
    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-7">

            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center
                      w-24 h-24 rounded-full
                      bg-[#6f3f1b] shadow-xl">

                <span class="text-5xl">☕</span>

            </a>

            <h1 class="text-3xl font-extrabold text-[#4b2714] mt-5">
                Coffee Enyong
            </h1>

            <p class="text-[#8b6347] mt-1">
                Your daily coffee needs
            </p>

        </div>


        <!-- Card -->
        <div class="bg-white rounded-[30px] shadow-2xl p-7 md:p-9">

            <div class="text-center mb-7">

                <h2 class="text-2xl font-bold text-[#4b2714]">
                    Welcome Back
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Login to continue ordering your favorite coffee
                </p>

            </div>


            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif


            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-50 text-red-600 text-sm">

                    <ul class="list-disc ml-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif


            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">

                @csrf


                <!-- Email -->
                <div class="mb-5">

                    <label
                        for="email"
                        class="block text-sm font-semibold text-[#4b2714] mb-2"
                    >
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your email"
                        class="w-full px-4 py-3.5
                               border border-[#dfc5aa]
                               rounded-2xl
                               outline-none
                               text-[#4b2714]
                               focus:border-[#8b5425]
                               focus:ring-2
                               focus:ring-[#8b5425]/20"
                    >

                </div>


                <!-- Password -->
                <div class="mb-4">

                    <label
                        for="password"
                        class="block text-sm font-semibold text-[#4b2714] mb-2"
                    >
                        Password
                    </label>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full px-4 py-3.5
                               border border-[#dfc5aa]
                               rounded-2xl
                               outline-none
                               text-[#4b2714]
                               focus:border-[#8b5425]
                               focus:ring-2
                               focus:ring-[#8b5425]/20"
                    >

                </div>


                <!-- Remember + Forgot -->
                <div class="flex items-center justify-between mb-7">

                    <label class="flex items-center gap-2 cursor-pointer">

                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 accent-[#8b5425]"
                        >

                        <span class="text-sm text-gray-600">
                            Remember me
                        </span>

                    </label>


                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="text-sm font-medium text-[#8b5425]
                                   hover:text-[#4b2714]"
                        >
                            Forgot password?
                        </a>

                    @endif

                </div>


                <!-- Login Button -->
                <button
                    type="submit"
                    class="w-full bg-[#7a421c]
                           text-white
                           py-3.5
                           rounded-2xl
                           font-bold
                           shadow-lg
                           hover:bg-[#5d3014]
                           transition
                           duration-300"
                >
                    ☕ Login
                </button>

            </form>


            <!-- Register -->
            @if (Route::has('register'))

                <div class="text-center mt-7">

                    <p class="text-sm text-gray-500">
                        Don't have an account?

                        <a
                            href="{{ route('register') }}"
                            class="font-bold text-[#8b5425]
                                   hover:text-[#4b2714]"
                        >
                            Sign Up
                        </a>
                    </p>

                </div>

            @endif

        </div>


        <!-- Back Home -->
        <div class="text-center mt-6">

            <a
                href="{{ route('home') }}"
                class="text-sm text-[#7a421c] hover:underline"
            >
                ← Back to Home
            </a>

        </div>

    </div>

</body>
</html>