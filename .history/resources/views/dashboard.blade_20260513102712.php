<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Welcome, {{ Auth::user()->name }}!</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded">Logout</button>
            </form>
        </div>
        <h2 class="text-xl mb-4">Registered Users ({{ count($users) }})</h2>
        <table class="w-full border">
            <thead class="bg-gray-200">
                <tr><th class="p-2">Name</th><th>Email</th><th>Phone</th></tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-t">
                    <td class="p-2">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
