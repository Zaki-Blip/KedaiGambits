<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | KEDAI GAMBITS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-green-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-green-600 p-6 text-white text-center">
            <h1 class="text-3xl font-bold">KEDAI GAMBITS</h1>
            <p class="text-green-100">All the best healthy eating recipes</p>
        </div>
        <div class="p-8">
            <div class="flex gap-4 mb-6 border-b">
                <a href="{{ route('register') }}" class="pb-2 px-4 text-gray-500">REGISTER</a>
                <a href="{{ route('login') }}" class="pb-2 px-4 text-green-600 border-b-2 border-green-600 font-semibold">LOGIN</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-2 border rounded-lg" required>
                </div>
                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700">LOGIN</button>
            </form>

            <!-- Daftar nomor telepon contoh (seperti di gambar Anda) -->
            <div class="mt-6 pt-4 border-t">
                <p class="text-xs text-gray-400 text-center mb-2">Demo accounts (from your image)</p>
                <div class="max-h-40 overflow-y-auto text-xs text-gray-500 grid grid-cols-2 gap-1">
                    @foreach(['+84 1234567890', '+84 1234567891', '+84 1234567892', '+84 1234570000', '+84 1234570001', '+84 1234580000'] as $phone)
                        <div>{{ $phone }}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</body>
</html>
