<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex flex-col">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Administrator</h1>
                
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>
        <main class="flex-grow flex flex-col items-center justify-center">
            <div class="bg-white p-10 rounded-xl shadow-md text-center">
                <h2 class="text-2xl font-bold mb-2 text-gray-800">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="text-gray-500">Anda berhasil melewati Middleware dan masuk ke area Admin.</p>
            </div>
        </main>
    </div>
</body>
</html>