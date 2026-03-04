<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $title; ?> - Admin HafalanKu
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@400;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white flex flex-col">
        <div class="p-6">
            <h1 class="text-2xl font-bold text-emerald-400">HafalanKu</h1>
            <p class="text-slate-400 text-xs mt-1">Admin Panel</p>
        </div>
        <nav class="flex-1 px-4 space-y-2">
            <a href="/admin/dashboard" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-th-large mr-3"></i> Dashboard
            </a>
            <a href="/admin/users" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-users mr-3"></i> Manajemen User
            </a>
            <a href="/admin/cms" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-edit mr-3"></i> CMS Landing
            </a>
            <a href="/admin/halaqah" class="flex items-center px-4 py-3 rounded-xl bg-slate-800 text-emerald-400">
                <i class="fas fa-layer-group mr-3"></i> Mapping Halaqah
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <a href="/logout"
                class="flex items-center px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                <i class="fas fa-sign-out-alt mr-3"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8">
        <header class="mb-8 flex justify-between items-center">
            <h2 class="text-3xl font-bold text-slate-800">
                <?php echo $title; ?>
            </h2>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')"
                class="bg-emerald-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-100">
                + Tambah Halaqah
            </button>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($halaqah as $h): ?>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex justify-between items-start mb-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fas fa-mosque"></i>
                        </div>
                        <button class="text-slate-300 hover:text-red-500 transition"><i class="fas fa-trash"></i></button>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">
                        <?php echo $h['name']; ?>
                    </h3>
                    <p class="text-sm text-slate-500 mt-1">Guru: <span class="font-semibold text-slate-700">
                            <?php echo $h['guru_name']; ?>
                        </span></p>
                    <div class="mt-6 pt-6 border-t border-slate-50 flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">12 Santri</span>
                        <a href="#" class="text-emerald-600 text-xs font-bold hover:underline">Kelola Member</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Modal Placeholder -->
    <div id="addModal"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-6 hidden">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl p-8">
            <h3 class="text-2xl font-bold text-slate-800 mb-6">Tambah Halaqah Baru</h3>
            <form action="/admin/halaqah" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Halaqah</label>
                    <input type="text" name="name" required
                        class="w-full p-3 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Guru</label>
                    <select name="guru_id" required
                        class="w-full p-3 border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-emerald-500">
                        <?php foreach ($gurus as $g): ?>
                            <option value="<?php echo $g['id']; ?>">
                                <?php echo $g['full_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex space-x-3 pt-4">
                    <button type="button" onclick="document.getElementById('addModal').classList.add('hidden')"
                        class="flex-1 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl">Batal</button>
                    <button type="submit"
                        class="flex-1 py-3 bg-emerald-600 text-white font-bold rounded-xl">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>