<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>
        <?php echo $title; ?> - HafalanKu
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        h1,
        h2,
        h3 {
            font-family: 'Outfit', sans-serif;
        }

        .font-arabic {
            font-family: 'Traditional Arabic', 'Amiri', serif;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 pb-24">

    <!-- Main Content Area -->
    <main class="min-h-screen">
        <?php echo $content; ?>
    </main>

    <!-- Bottom Navigation (Mobile First) -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 glass-nav safe-bottom">
        <div class="flex justify-around items-center h-16">
            <?php if($_SESSION['role'] == 'santri'): ?>
                <a href="/santri/dashboard" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <i class="fas fa-home text-lg mb-1"></i>
                    <span class="text-[10px] font-bold">Beranda</span>
                </a>
                <a href="/santri/setoran" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'setoran') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-full flex items-center justify-center -mt-8 shadow-lg shadow-emerald-200 border-4 border-white transition transform active:scale-90">
                        <i class="fas fa-plus text-lg"></i>
                    </div>
                    <span class="text-[10px] font-bold mt-1">Setor</span>
                </a>
                <a href="/santri/portfolio" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'portfolio') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <i class="fas fa-book-open text-lg mb-1"></i>
                    <span class="text-[10px] font-bold">Portfolio</span>
                </a>
            <?php elseif($_SESSION['role'] == 'guru'): ?>
                <a href="/guru/worklist" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'worklist') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <i class="fas fa-list-ul text-lg mb-1"></i>
                    <span class="text-[10px] font-bold">Antrian</span>
                </a>
                <a href="/guru/offline" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'offline') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <div class="w-12 h-12 bg-emerald-600 text-white rounded-full flex items-center justify-center -mt-8 shadow-lg shadow-emerald-200 border-4 border-white transition transform active:scale-90">
                        <i class="fas fa-pen-nib text-lg"></i>
                    </div>
                    <span class="text-[10px] font-bold mt-1">Off-Setor</span>
                </a>
                <a href="/guru/chat" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'chat') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                    <i class="fas fa-comment-dots text-lg mb-1"></i>
                    <span class="text-[10px] font-bold">Chat</span>
                </a>
            <?php endif; ?>
            
            <a href="/profile" class="flex flex-col items-center justify-center w-full <?php echo strpos($_SERVER['REQUEST_URI'], 'profile') !== false ? 'text-emerald-600' : 'text-slate-400'; ?>">
                <i class="fas fa-user-circle text-lg mb-1"></i>
                <span class="text-[10px] font-bold">Profil</span>
            </a>
        </div>
    </nav>

    <script src="/js/quran-viewer.js"></script>
    <?php if (isset($scripts))
        echo $scripts; ?>
</body>

</html>