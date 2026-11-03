<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>បន្ថែមកាហ្វេ - កាហ្វេ អ៊ីញ៉ុង</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Noto Sans Khmer', sans-serif;
        }
    </style>
</head>

<body class="bg-stone-100 min-h-screen">

    <!-- Header -->
    <header class="bg-stone-900 text-white shadow-lg">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">

            <div>
                <h1 class="text-2xl font-bold">
                    ☕ កាហ្វេ អ៊ីញ៉ុង
                </h1>

                <p class="text-stone-400 text-sm mt-1">
                    បន្ថែមកាហ្វេថ្មី
                </p>
            </div>

            <a
                href="{{ route('admin.products.index') }}"
                class="bg-stone-700 hover:bg-stone-600 px-5 py-3 rounded-xl transition"
            >
                ← ត្រឡប់
            </a>

        </div>
    </header>


    <!-- Main -->
    <main class="max-w-5xl mx-auto px-6 py-10">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- Title -->
            <div class="bg-gradient-to-r from-amber-800 to-stone-900 text-white p-8">

                <h2 class="text-3xl font-bold">
                    ➕ បន្ថែមកាហ្វេថ្មី
                </h2>

                <p class="text-stone-300 mt-2">
                    បំពេញព័ត៌មានខាងក្រោម ដើម្បីបន្ថែមកាហ្វេទៅក្នុងម៉ឺនុយ
                </p>

            </div>


            <!-- Form -->
            <form
                action="{{ route('admin.products.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-8"
            >

                @csrf


                <!-- Error -->
                @if ($errors->any())

                    <div class="mb-8 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-5">

                        <div class="font-bold mb-2">
                            ⚠️ សូមពិនិត្យព័ត៌មាន
                        </div>

                        <ul class="list-disc ml-6 space-y-1 text-sm">

                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach

                        </ul>

                    </div>

                @endif


                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                    <!-- Left -->
                    <div class="space-y-6">

                        <!-- Name -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                ឈ្មោះកាហ្វេ
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="ឧ. កាហ្វេទឹកដោះគោ"
                                required
                                class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-600 focus:border-amber-600 outline-none"
                            >

                        </div>


                        <!-- Category -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                ប្រភេទកាហ្វេ
                            </label>

                            <select
                                name="category_id"
                                required
                                class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-600 outline-none"
                            >

                                <option value="">
                                    -- ជ្រើសរើសប្រភេទ --
                                </option>

                                @foreach ($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <!-- Price -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                តម្លៃ
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    name="price"
                                    value="{{ old('price') }}"
                                    placeholder="8000"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="w-full border border-stone-300 rounded-xl px-4 py-3 pr-16 focus:ring-2 focus:ring-amber-600 outline-none"
                                >

                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-stone-500 font-bold">
                                    ៛
                                </span>

                            </div>

                        </div>


                        <!-- Description -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                ពិពណ៌នា
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                placeholder="សរសេរព័ត៌មានអំពីកាហ្វេ..."
                                class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-600 outline-none resize-none"
                            >{{ old('description') }}</textarea>

                        </div>


                        <!-- Available -->
                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-5">

                            <label class="flex items-center gap-3 cursor-pointer">

                                <input
                                    type="checkbox"
                                    name="is_available"
                                    value="1"
                                    {{ old('is_available', true) ? 'checked' : '' }}
                                    class="w-5 h-5 accent-amber-700"
                                >

                                <div>

                                    <div class="font-bold text-stone-800">
                                        កាហ្វេអាចលក់បាន
                                    </div>

                                    <div class="text-sm text-stone-500">
                                        បង្ហាញកាហ្វេនេះនៅលើម៉ឺនុយអតិថិជន
                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>


                    <!-- Right -->
                    <div class="space-y-6">

                        <!-- Upload -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                📁 Upload រូបភាព
                            </label>

                            <div class="border-2 border-dashed border-stone-300 rounded-2xl p-6 text-center hover:border-amber-600 transition">

                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="w-full text-sm"
                                    onchange="previewUpload(event)"
                                >

                                <p class="text-sm text-stone-500 mt-3">
                                    JPG, JPEG, PNG ឬ WEBP · អតិបរមា 2MB
                                </p>

                            </div>

                        </div>


                        <!-- OR -->
                        <div class="flex items-center gap-4">

                            <div class="h-px bg-stone-200 flex-1"></div>

                            <span class="text-stone-400 font-bold">
                                ឬ
                            </span>

                            <div class="h-px bg-stone-200 flex-1"></div>

                        </div>


                        <!-- Image URL -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                🔗 Link រូបភាព
                            </label>

                            <input
                                type="url"
                                name="image_url"
                                id="image_url"
                                value="{{ old('image_url') }}"
                                placeholder="https://example.com/coffee.jpg"
                                class="w-full border border-stone-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-amber-600 outline-none"
                                oninput="previewUrl(this.value)"
                            >

                            <p class="text-sm text-stone-500 mt-2">
                                អ្នកអាចបិទភ្ជាប់ Link រូបភាពពី Internet
                            </p>

                        </div>


                        <!-- Preview -->
                        <div>

                            <label class="block font-bold text-stone-700 mb-2">
                                👁️ មើលរូបភាព
                            </label>

                            <div
                                id="previewContainer"
                                class="bg-stone-100 rounded-2xl min-h-72 flex items-center justify-center overflow-hidden border border-stone-200"
                            >

                                <div
                                    id="previewEmpty"
                                    class="text-center text-stone-400 p-8"
                                >

                                    <div class="text-6xl mb-4">
                                        ☕
                                    </div>

                                    <p>
                                        រូបភាពនឹងបង្ហាញនៅទីនេះ
                                    </p>

                                </div>

                                <img
                                    id="previewImage"
                                    src=""
                                    alt="Preview"
                                    class="hidden w-full h-72 object-cover"
                                >

                            </div>

                        </div>

                    </div>

                </div>


                <!-- Buttons -->
                <div class="mt-10 pt-8 border-t border-stone-200 flex flex-col sm:flex-row gap-4 justify-end">

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="px-7 py-3 rounded-xl border border-stone-300 text-stone-700 font-bold text-center hover:bg-stone-100 transition"
                    >
                        បោះបង់
                    </a>

                    <button
                        type="submit"
                        class="px-8 py-3 rounded-xl bg-amber-700 hover:bg-amber-800 text-white font-bold shadow-lg transition"
                    >
                        ☕ បន្ថែមកាហ្វេ
                    </button>

                </div>

            </form>

        </div>

    </main>


    <script>

        // Preview uploaded image
        function previewUpload(event) {

            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const url = URL.createObjectURL(file);

            showPreview(url);
        }


        // Preview image URL
        function previewUrl(url) {

            if (!url) {
                hidePreview();
                return;
            }

            showPreview(url);
        }


        // Show preview
        function showPreview(url) {

            const image = document.getElementById('previewImage');
            const empty = document.getElementById('previewEmpty');

            image.src = url;

            image.onload = function () {
                image.classList.remove('hidden');
                empty.classList.add('hidden');
            };

            image.onerror = function () {
                image.classList.add('hidden');
                empty.classList.remove('hidden');
            };
        }


        // Hide preview
        function hidePreview() {

            const image = document.getElementById('previewImage');
            const empty = document.getElementById('previewEmpty');

            image.src = '';

            image.classList.add('hidden');
            empty.classList.remove('hidden');
        }

    </script>

</body>

</html>