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
            <a href="/admin/cms" class="flex items-center px-4 py-3 rounded-xl bg-slate-800 text-emerald-400">
                <i class="fas fa-edit mr-3"></i> CMS Landing
            </a>
            <a href="/admin/halaqah" class="flex items-center px-4 py-3 rounded-xl hover:bg-slate-800 transition">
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
        <h2 class="text-3xl font-bold text-slate-800 mb-8">
            <?php echo $title; ?>
        </h2>

        <div class="space-y-8">
            <!-- FAQ Section -->
            <section class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-slate-800">Manajemen FAQ</h3>
                    <button class="text-emerald-600 font-bold text-sm">+ Tambah FAQ</button>
                </div>
                <div class="space-y-4">
                    <?php if (empty($faqs)): ?>
                        <p class="text-slate-400 text-center py-4">Belum ada FAQ.</p>
                    <?php else: ?>
                        <?php foreach ($faqs as $faq): ?>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex justify-between items-center">
                                <div>
                                    <h4 class="font-bold text-slate-700">
                                        <?php echo $faq['question']; ?>
                                    </h4>
                                    <p class="text-sm text-slate-500 mt-1">
                                        <?php echo $faq['answer']; ?>
                                    </p>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-blue-400 hover:text-blue-600"><i class="fas fa-edit"></i></button>
                                    <button class="text-red-400 hover:text-red-600"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Testimonials Section -->
            <section class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-slate-800">Testimonials</h3>
                    <button class="text-emerald-600 font-bold text-sm">+ Tambah Testimoni</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php if (empty($testimonials)): ?>
                        <p class="text-slate-400 text-center py-4 col-span-2">Belum ada testimoni.</p>
                    <?php else: ?>
                        <?php foreach ($testimonials as $testi): ?>
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <div class="flex justify-between">
                                    <h4 class="font-bold text-slate-700">
                                        <?php echo $testi['name']; ?>
                                    </h4>
                                    <span class="text-xs text-slate-400">
                                        <?php echo $testi['role']; ?>
                                    </span>
                                </div>
                                <p class="text-sm text-slate-500 mt-2 italic">"
                                    <?php echo $testi['content']; ?>"
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </main>
</body>

</html>