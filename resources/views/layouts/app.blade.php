<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria - Stok Opname Frozen Food</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <nav class="bg-slate-900 text-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-wider text-white">
                Frozeria <span class="text-xs font-light text-slate-400">Stok Dashboard</span>
            </a>
            <div class="flex items-center space-x-8 text-sm font-medium">
                <a href="{{ route('dashboard') }}" class="hover:text-amber-400 transition duration-150">Dashboard</a>
                <a href="{{ route('categories.index') }}" class="hover:text-amber-400 transition duration-150">Kategori</a>
                <a href="{{ route('bantuan') }}" class="hover:text-amber-400 transition duration-150">Bantuan</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-8">
        @if(session('success'))
            <div class="bg-emerald-500 text-white p-4 rounded-lg mb-6 shadow-sm border border-emerald-600 flex items-center justify-between animate-fade-in">
                <div class="flex items-center space-x-2">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>