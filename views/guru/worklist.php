<div class="p-6 space-y-6">
    <header class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Antrian Guru</h1>
            <p class="text-slate-500 text-sm font-medium">Bantu santri menyempurnakan hafalan</p>
        </div>
        <div
            class="w-10 h-10 bg-white shadow-sm border border-slate-100 rounded-xl flex items-center justify-center text-slate-400">
            <i class="fas fa-filter"></i>
        </div>
    </header>

    <?php if (isset($_GET['success']) || isset($_GET['offline_success'])): ?>
        <div
            class="bg-emerald-600 p-4 rounded-2xl text-white flex items-center shadow-lg shadow-emerald-100 animate-bounce">
            <i class="fas fa-check-circle mr-3"></i>
            <span class="text-xs font-bold">Data berhasil disimpan!</span>
        </div>
    <?php endif; ?>

    <!-- Worklist -->
    <div class="space-y-4">
        <?php if (empty($worklist)): ?>
            <div class="bg-white p-12 rounded-3xl border border-slate-100 text-center space-y-4">
                <div
                    class="w-16 h-16 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center mx-auto text-2xl">
                    <i class="fas fa-check-double"></i>
                </div>
                <p class="text-slate-400 font-medium">Tidak ada antrian setoran.</p>
            </div>
        <?php else: ?>
            <?php foreach ($worklist as $item): ?>
                <a href="/guru/review/<?php echo $item['id']; ?>"
                    class="block bg-white p-4 rounded-2xl border border-slate-100 hover:border-emerald-200 transition shadow-sm active:scale-95 transform">
                    <div class="flex items-center space-x-4">
                        <div
                            class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center font-bold">
                            <?php echo substr($item['santri_name'], 0, 1); ?>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-bold text-slate-800 text-sm">
                                <?php echo $item['santri_name']; ?>
                            </h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Surah
                                <?php echo $item['surah_number']; ?>:
                                <?php echo $item['ayat_from']; ?>-
                                <?php echo $item['ayat_to']; ?>
                            </p>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-[10px] font-bold uppercase py-1 px-2 bg-orange-50 text-orange-600 rounded-lg">Pending</span>
                            <p class="text-[10px] text-slate-400 mt-2">
                                <?php echo date('H:i', strtotime($item['submitted_at'])); ?>
                            </p>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>