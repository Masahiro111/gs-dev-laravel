<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'NoteHub' }}</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-gray-100">
    {{-- ヘッダー --}}
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4">
            <h1 class="text-2xl font-bold">
                <a href="/" class="text-blue-600 hover:text-blue-800">NoteHub</a>
            </h1>
        </div>
    </header>

    {{-- メインコンテンツ --}}
    <main class="container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    {{-- フッター --}}
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>&copy; NoteHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>