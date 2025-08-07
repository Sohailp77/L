<!DOCTYPE html>
<html lang="en" class="h-full bg-white">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex flex-col h-full">
    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-green-600">FindIt</h1>
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="text-sm text-gray-700 hover:text-green-600">Login</a>
                <a href="{{ route('register') }}"
                    class="text-sm bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Register</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="flex-grow flex items-center justify-center text-center bg-gray-50 px-4">
        <div class="max-w-2xl space-y-6">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900">Welcome to FindIt</h2>
            <p class="text-lg text-gray-600">
                Your ultimate solution for finding lost items and reporting found belongings.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}"
                    class="bg-green-600 text-white px-6 py-3 rounded-lg text-lg hover:bg-green-700 transition">Get
                    Started</a>
                <a href="{{ route('login') }}"
                    class="text-green-600 px-6 py-3 rounded-lg text-lg border border-green-600 hover:bg-green-50 transition">Login</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} FindIt. All rights reserved.
        </div>
    </footer>
</body>

</html>
