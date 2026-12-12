<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portfolio Mahasiswa') | PPWL</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Aset Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @if (isset($slot))
        <div class="min-h-screen flex flex-col" style="background-color: var(--bg-primary); color: var(--text-primary);">
            @include('partials.navbar')

            @isset($header)
                <header style="background-color: var(--bg-card); border-bottom: 1px solid var(--border-color);">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="py-8 flex-1">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>

            @include('partials.footer')
        </div>
    @else
        <!-- Navbar -->
        @include('partials.navbar')

        <!-- Konten -->
        <main class="main-content">
            <div class="container">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        @include('partials.footer')
    @endif
</body>
</html>
