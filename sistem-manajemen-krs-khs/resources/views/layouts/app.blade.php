<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'SIP.KRS')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100">

<!-- SIDEBAR -->
<div class="fixed top-0 left-0 w-64 h-full bg-slate-800 text-white z-50">
    <div class="p-5">
        <h2 class="text-2xl font-bold mb-6 text-center">SIP.KRS</h2>

        <nav class="space-y-2">
            @if(auth()->user()->role == 'dosen')
                <a href="{{ route('dosen.dashboard') }}" class="block px-4 py-2 hover:bg-slate-700 rounded">Dashboard</a>
                <a href="{{ route('dosen.kelas') }}" class="block px-4 py-2 hover:bg-slate-700 rounded">Kelas Diampu</a>
                <a href="{{ route('dosen.nilai') }}" class="block px-4 py-2 hover:bg-slate-700 rounded">Input Nilai</a>
            @endif
        </nav>
    </div>
</div>

<!-- CONTENT -->
<div class="ml-64 relative z-0">

    <!-- NAVBAR -->
    <div class="bg-white shadow p-4">
        <h1 class="text-xl font-semibold">@yield('title')</h1>
    </div>

    <!-- MAIN -->
    <main class="p-6 relative z-0">
        @yield('content')
    </div>

</div>

</body>
</html>