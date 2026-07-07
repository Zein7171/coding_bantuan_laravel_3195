<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Katalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-slate-800">Katalog Event</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow border hover:border-indigo-500 transition">
                <h2 class="font-bold text-lg">Workshop Laravel Dasar</h2>
                <p class="text-slate-500 text-sm mt-2">Belajar routing dan blade template.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border hover:border-indigo-500 transition">
                <h2 class="font-bold text-lg">Seminar UI/UX</h2>
                <p class="text-slate-500 text-sm mt-2">Desain modern dengan Tailwind CSS.</p>
            </div>
        </div>
        <div class="mt-8 space-x-4">
            <a href="/profil" class="text-indigo-600 font-bold hover:underline">← Kembali ke Profil</a>
            <a href="/bantuan" class="bg-slate-800 text-white px-4 py-2 rounded-lg">Bantuan</a>
        </div>
    </div>
</body>
</html>