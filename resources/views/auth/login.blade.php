<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-gray-900 to-gray-700 flex items-center justify-center">

    <div class="w-full max-w-md bg-gray-100 rounded-2xl shadow-2xl p-8">
        <!-- Title -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Admin Login</h1>
            <p class="text-sm text-gray-600 mt-1">
                Masuk untuk mengelola data warga
            </p>
        </div>

        <!-- Error -->
        @if ($errors->any())
        <div class="mb-4 text-sm text-gray-800 bg-gray-300 p-3 rounded-lg border border-gray-400">
            {{ $errors->first() }}
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input type="email" name="email" required autofocus
                    class="w-full px-4 py-2 border border-gray-400 rounded-lg bg-white
                           focus:ring-2 focus:ring-gray-600 focus:outline-none">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Password
                </label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 border border-gray-400 rounded-lg bg-white
                           focus:ring-2 focus:ring-gray-600 focus:outline-none">
            </div>

            <!-- Remember -->
            <div class="flex items-center">
                <label class="flex items-center text-sm text-gray-700">
                    <input type="checkbox" name="remember"
                        class="rounded border-gray-400 text-gray-800 focus:ring-gray-600">
                    <span class="ml-2">Remember me</span>
                </label>
            </div>

            <!-- Button -->
            <button type="submit"
                class="w-full bg-gray-800 hover:bg-gray-900 text-white py-2 rounded-lg font-semibold transition">
                Login
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center mt-6">
            <a href="/" class="text-sm text-gray-700 hover:underline">
                ← Kembali ke Dashboard
            </a>
        </div>
    </div>

</body>

</html>