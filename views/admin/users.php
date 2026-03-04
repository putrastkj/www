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
            <a href="/admin/users" class="flex items-center px-4 py-3 rounded-xl bg-slate-800 text-emerald-400">
                <i class="fas fa-users mr-3"></i> Manajemen User
            </a>
            <a href="/admin/cms" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-edit mr-3"></i> CMS Landing
            </a>
            <a href="/admin/halaqah" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-layer-group mr-3"></i> Mapping Halaqah
            </a>
            <a href="/admin/analytics" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
                <i class="fas fa-chart-line mr-3"></i> Analytics
            </a>
        </nav>
        <div class="p-4 border-t border-slate-800">
            <a href="/logout"
                class="flex items-center px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition">
                <i class="fas fa-sign-out-alt mr-3"></i> Keluar
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8">
        <header class="mb-8 flex justify-between items-center">
            <h2 class="text-3xl font-bold text-slate-800">
                <?php echo $title; ?>
            </h2>
            <div class="flex items-center space-x-4">
                <button
                    class="w-10 h-10 bg-white rounded-full shadow-sm flex items-center justify-center text-slate-500">
                    <i class="fas fa-bell"></i>
                </button>
                <div class="bg-white px-4 py-2 rounded-xl shadow-sm flex items-center">
                    <div
                        class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center font-bold mr-3">
                        A</div>
                    <span class="font-semibold text-slate-700">Administrator</span>
                </div>
            </div>
        </header>

        <!-- Stats Grid (Placeholder for Dashboard) -->
        <?php if ($title == 'Admin Dashboard'): ?>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium">Total Santri</h3>
                    <p class="text-3xl font-bold text-slate-900 mt-1">1,248</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium">Hafalan Lulus</h3>
                    <p class="text-3xl font-bold text-slate-900 mt-1">45,021</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium">Pending Review</h3>
                    <p class="text-3xl font-bold text-slate-900 mt-1">89</p>
                </div>
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-xl">
                            <i class="fas fa-database"></i>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium">Storage Used</h3>
                    <p class="text-3xl font-bold text-slate-900 mt-1">12.4 GB</p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Dynamic Content -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <?php if (isset($users)): ?>
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Terdaftar</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($users as $user): ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">
                                        <?php echo $user['full_name']; ?>
                                    </div>
                                    <div class="text-xs text-slate-500">@
                                        <?php echo $user['username']; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded-lg text-xs font-bold uppercase">
                                        <?php echo $user['role']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($user['is_active']): ?>
                                        <span class="flex items-center text-emerald-600 text-sm font-medium">
                                            <i class="fas fa-check-circle mr-1.5"></i> Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="flex items-center text-orange-600 text-sm font-medium">
                                            <i class="fas fa-clock mr-1.5"></i> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">
                                    <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if (!$user['is_active']): ?>
                                        <form action="/admin/users/approve/<?php echo $user['id']; ?>" method="POST">
                                            <button
                                                class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-emerald-700 transition">
                                                Setujui
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>

    <!-- UX Gating for Admin Mobile -->
    <div class="fixed inset-0 bg-slate-900 z-[100] flex flex-col items-center justify-center p-6 text-center md:hidden">
        <div
            class="w-20 h-20 bg-emerald-500/10 text-emerald-500 rounded-full flex items-center justify-center text-3xl mb-6">
            <i class="fas fa-desktop"></i>
        </div>
        <h2 class="text-white text-2xl font-bold mb-4">Desktop Required</h2>
        <p class="text-slate-400 max-w-sm">Halaman Admin hanya dapat diakses melalui perangkat desktop untuk kenyamanan
            manajemen data.</p>
        <a href="/" class="mt-8 text-emerald-400 font-bold">Kembali ke Beranda</a>
    </div>
</body>

</html>