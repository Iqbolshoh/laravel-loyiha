<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Education Management')</title>

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">

    <!-- Header -->
    <header class="border-b bg-white">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-4">

            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-700">
                Edu Manager
            </a>

            <nav class="flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-blue-600 transition">
                    Home
                </a>

                <a href="{{ route('groups.index') }}" class="text-slate-600 hover:text-blue-600 transition">
                    Groups
                </a>

                <a href="{{ route('students.index') }}" class="text-slate-600 hover:text-blue-600 transition">
                    Students
                </a>
            </nav>

        </div>
    </header>

    <!-- Main -->
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-6 py-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t bg-white">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} Education Management System</p>

            <p>Laravel 13 • Tailwind CSS</p>
        </div>
    </footer>

</body>

</html>