<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>POS System</title>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('partials.sidebar')

    <div class="flex-1 flex flex-col">

        {{-- Navbar --}}
        @include('partials.navbar')

        {{-- Alert Section --}}
        <x-alert />

        {{-- Main Content --}}
        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>