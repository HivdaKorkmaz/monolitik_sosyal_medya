<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Social</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-blue-600 tracking-tight">Basic Social</a>
            @auth
            <div class="flex items-center gap-4">
                <a href="{{ route('feed') }}" class="text-sm text-gray-600 hover:text-blue-600 font-medium">Ana Akış</a>
                <a href="{{ route('profile.show', auth()->user()->username) }}" class="text-sm text-gray-600 hover:text-blue-600 font-medium">Profilim</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">Çıkış Yap</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    <main class="max-w-2xl mx-auto px-4 py-8">
        @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </main>

</body>
</html>
