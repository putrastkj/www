<div class="p-6 space-y-8">
    <!-- Header -->
    <header class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Assalamu'alaikum,</h1>
            <p class="text-slate-500 font-medium">Semangat muraja'ah hari ini! 🖐️</p>
        </div>
        <div
            class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center font-bold text-lg ring-4 ring-white shadow-sm">
            S
        </div>
    </header>

    <!-- Stats Card -->
    <div
        class="bg-emerald-600 rounded-3xl p-6 text-white shadow-xl shadow-emerald-100 flex justify-between items-center relative overflow-hidden">
        <div class="relative z-10">
            <div class="text-emerald-100 text-sm font-medium mb-1">Total Hafalan Lulus</div>
            <div class="text-3xl font-bold"><?php echo $stats['total_lulus']; ?> <span class="text-sm font-normal opacity-70">Setoran</span></div>
            <div class="mt-4 flex items-center bg-white/20 backdrop-blur-md rounded-full px-3 py-1 text-xs w-max">
                <i class="fas fa-fire mr-1.5 text-orange-400"></i> New Streak Coming!
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full"></div>
        <i class="fas fa-quran text-6xl text-white/10 absolute right-6 top-6"></i>
    </div>

    <!-- Announcement Slider -->
    <div class="swiper ann-slider rounded-2xl overflow-hidden shadow-sm border border-slate-100">
        <div class="swiper-wrapper">
            <div class="swiper-slide bg-blue-600 p-6 text-white h-32 flex items-center">
                <div>
                    <h3 class="font-bold text-lg">Ujian Syahadah Akir Tahun</h3>
                    <p class="text-blue-100 text-xs">Daftar sebelum 15 Maret 2026</p>
                </div>
            </div>
            <div class="swiper-slide bg-amber-500 p-6 text-white h-32 flex items-center">
                <div>
                    <h3 class="font-bold text-lg">Sesi Halaqah Bersama</h3>
                    <p class="text-amber-50 text-xs">Selasa, 16:00 WIB di Masjid Al-Ikhlas</p>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-bullseye"></i>
            </div>
            <h4 class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-1">Sisa Target</h4>
            <p class="text-xl font-bold text-slate-800"><?php echo $stats['sisa_target']; ?></p>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm">
            <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-xl flex items-center justify-center mb-3">
                <i class="fas fa-award"></i>
            </div>
            <h4 class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-1">Badges</h4>
            <p class="text-xl font-bold text-slate-800"><?php echo $stats['badges_unlocked']; ?></p>
        </div>
    </div>

    <!-- Recent Activity -->
    <div>
        <div class="flex justify-between items-center mb-4 px-1">
            <h3 class="font-bold text-slate-800">Aktivitas Terakhir</h3>
            <a href="/santri/portfolio" class="text-emerald-600 text-xs font-bold">Lihat Semua</a>
        </div>
        <div class="space-y-3">
            <?php if(empty($recent)): ?>
                <p class="text-center text-slate-400 text-sm py-4">Belum ada aktivitas.</p>
            <?php else: ?>
                <?php foreach($recent as $item): ?>
                    <div class="bg-white p-4 rounded-2xl flex items-start space-x-4 border border-slate-50 shadow-sm">
                        <div class="w-12 h-12 <?php echo $item['status'] == 'reviewed_lulus' ? 'bg-emerald-50 text-emerald-600' : 'bg-orange-50 text-orange-600'; ?> rounded-xl flex items-center justify-center shrink-0 text-lg">
                            <i class="fas <?php echo $item['status'] == 'reviewed_lulus' ? 'fa-check' : 'fa-clock'; ?>"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h4 class="font-bold text-slate-800 text-sm"><?php echo $item['surah_name'] ?? 'Surah ' . $item['surah_number']; ?>: <?php echo $item['ayat_from']; ?>-<?php echo $item['ayat_to']; ?></h4>
                                <span class="text-[10px] text-slate-400"><?php echo date('H:i', strtotime($item['submitted_at'] ?? $item['offline_at'])); ?></span>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">Status: <span class="<?php echo $item['status'] == 'reviewed_lulus' ? 'text-emerald-600' : 'text-orange-600'; ?> font-bold uppercase tracking-tighter"><?php echo str_replace('reviewed_', '', $item['status']); ?></span></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const swiper = new Swiper('.ann-slider', {
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        autoplay: {
            delay: 3000,
        },
    });
</script>