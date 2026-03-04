<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $title; ?> - HafalanKu
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Outfit:wght@400;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">
    <nav class="sticky top-0 z-50 glass">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-bold text-emerald-600">HafalanKu</a>
            <div class="space-x-4">
                <a href="/login" class="px-4 py-2 text-slate-600 hover:text-emerald-600 transition">Masuk</a>
                <a href="/register"
                    class="px-6 py-2 bg-emerald-600 text-white rounded-full hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">Daftar</a>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero Section -->
        <section class="relative py-20 overflow-hidden bg-white">
            <div class="container mx-auto px-6 relative z-10 flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-6 text-slate-900">Setorkan Hafalanmu
                        <span class="text-emerald-600">Lebih Mudah</span> & Terukur.</h1>
                    <p class="text-lg text-slate-600 mb-8 max-w-lg">Wujudkan impian menjadi Hafiz/ah dengan sistem
                        setoran online audio dan tatap muka yang terintegrasi. Pantau progress harianmu dengan mudah.
                    </p>
                    <div class="flex space-x-4">
                        <a href="/register"
                            class="px-8 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition shadow-xl shadow-emerald-100 flex items-center">
                            Mulai Sekarang <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <div class="relative w-full max-w-md">
                        <div
                            class="absolute -top-10 -left-10 w-64 h-64 bg-emerald-100 rounded-full blur-3xl opacity-50">
                        </div>
                        <div
                            class="absolute -bottom-10 -right-10 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50">
                        </div>
                        <img src="https://images.unsplash.com/photo-1591154665855-51faad52b30e?auto=format&fit=crop&q=80&w=600"
                            alt="Quran"
                            class="relative rounded-3xl shadow-2xl border-4 border-white transform rotate-3 hover:rotate-0 transition duration-500">
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats -->
        <section class="py-12 bg-slate-50">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-4xl font-bold text-emerald-600 mb-2">1,200+</div>
                        <div class="text-slate-500 uppercase tracking-wider text-sm">Santri Aktif</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-emerald-600 mb-2">45+</div>
                        <div class="text-slate-500 uppercase tracking-wider text-sm">Ustadz/ah</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-emerald-600 mb-2">500k</div>
                        <div class="text-slate-500 uppercase tracking-wider text-sm">Ayat Lulus</div>
                    </div>
                    <div class="text-center">
                        <div class="text-4xl font-bold text-emerald-600 mb-2">100%</div>
                        <div class="text-slate-500 uppercase tracking-wider text-sm">Terpantau</div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white py-12 border-t border-slate-100">
        <div class="container mx-auto px-6 text-center">
            <p class="text-slate-500">&copy; 2026 HafalanKu. Final Version for Excellence.</p>
        </div>
    </footer>
</body>

</html>