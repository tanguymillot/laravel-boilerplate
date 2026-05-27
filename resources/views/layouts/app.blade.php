<!DOCTYPE html>
<html lang="fr" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased">

<div class="flex h-full">
    <!-- Sidebar -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-gray-200">
        <div class="flex items-center h-16 px-6 border-b border-gray-100">
            <span class="text-xl font-bold text-indigo-600">App</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-nav-link>
            <x-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')">
                Settings
            </x-nav-link>
        </nav>
        <div class="px-4 py-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-3 py-2 text-sm text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-50">
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <main class="flex-1 lg:pl-64 flex flex-col min-h-screen">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
            <div class="flex items-center space-x-3">
                @yield('header-actions')
            </div>
        </header>

        @if(session('success'))
            <div class="mx-6 mt-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 mt-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </main>
</div>

@stack('scripts')
</body>
</html>
