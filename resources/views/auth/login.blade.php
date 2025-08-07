<!DOCTYPE html>
<html lang="en" class="h-full bg-gradient-to-br from-gray-100 to-gray-200">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="h-full flex items-center justify-center font-sans">

    <form method="POST" action="{{ route('login') }}" class="bg-white p-8 rounded-xl shadow-xl w-full max-w-md space-y-6">
        @csrf

        <!-- Heading -->
        <div class="text-center">
            <h1 class="text-3xl font-bold text-gray-800">Welcome Back</h1>
            <p class="text-sm text-gray-500 mt-1">Please login to your account</p>
        </div>

        <!-- Input Fields -->
        <div class="space-y-4">
            <div>
                <input name="email" type="email" placeholder="Email"
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <input name="password" type="password" placeholder="Password"
                    class="w-full mt-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                    required>
            </div>
        </div>

        <!-- Submit Button -->
        <button
            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium transition duration-200">
            Login
        </button>

        <!-- Register Link -->
        <div class="text-center">
            <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:underline">
                Don’t have an account? Register
            </a>
        </div>
    </form>

</body>

</html>
