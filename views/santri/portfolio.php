<div class="p-6 space-y-8 pb-32">
    <!-- Header -->
    <header class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-slate-800">Portfolio Hafalan</h1>
        <div
            class="w-10 h-10 bg-white shadow-sm border border-slate-100 rounded-xl flex items-center justify-center text-slate-400">
            <i class="fas fa-filter text-xs"></i>
        </div>
    </header>

    <!-- Detailed Stats -->
    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Lulus</div>
            <div class="text-2xl font-bold text-emerald-600">
                <?php echo $stats['total_lulus']; ?> <span class="text-xs text-slate-400 font-medium">Setoran</span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Metode</div>
            <div class="flex items-center space-x-2 mt-1">
                <span class="text-[10px] font-bold px-2 py-1 bg-blue-50 text-blue-600 rounded-md">Online:
                    <?php echo $stats['total_online']; ?>
                </span>
                <span class="text-[10px] font-bold px-2 py-1 bg-purple-50 text-purple-600 rounded-md">Off:
                    <?php echo $stats['total_offline']; ?>
                </span>
            </div>
        </div>
    </div>

    <!-- History Timeline -->
    <div class="space-y-4">
        <h3 class="font-bold text-slate-800 px-1">Riwayat Setoran</h3>

        <?php if (empty($history)): ?>
            <div class="bg-white p-12 rounded-3xl border border-slate-100 text-center">
                <p class="text-slate-400 text-sm">Belum ada riwayat setoran.</p>
            </div>
        <?php else: ?>
            <div
                class="space-y-4 relative before:absolute before:left-6 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-100">
                <?php foreach ($history as $item): ?>
                    <div class="relative pl-12">
                        <!-- Timeline Dot -->
                        <div class="absolute left-4 top-1 w-4 h-4 rounded-full border-4 border-white shadow-sm <?php
                        echo $item['status'] == 'reviewed_lulus' ? 'bg-emerald-500' : ($item['status'] == 'pending' ? 'bg-orange-400' : 'bg-red-400');
                        ?>"></div>

                        <div class="bg-white p-4 rounded-2xl border border-slate-50 shadow-sm">
                            <div class="flex justify-between items-start mb-2">
                                <h4 class="font-bold text-slate-800 text-sm">
                                    <?php echo $item['surah_name'] ?? 'Surah ' . $item['surah_number']; ?>:
                                    <?php echo $item['ayat_from']; ?>-
                                    <?php echo $item['ayat_to']; ?>
                                </h4>
                                <span class="text-[10px] font-bold uppercase py-1 px-2 rounded-lg <?php
                                echo $item['status'] == 'reviewed_lulus' ? 'bg-emerald-50 text-emerald-600' : ($item['status'] == 'pending' ? 'bg-orange-50 text-orange-600' : 'bg-red-50 text-red-600');
                                ?>">
                                    <?php echo str_replace('reviewed_', '', $item['status']); ?>
                                </span>
                            </div>

                            <div class="flex items-center space-x-3 text-[10px] text-slate-400">
                                <span><i class="far fa-calendar-alt mr-1"></i>
                                    <?php echo date('d M Y', strtotime($item['submitted_at'] ?? $item['offline_at'])); ?>
                                </span>
                                <span><i class="fas fa-tag mr-1"></i>
                                    <?php echo strtoupper(str_replace('_', ' ', $item['mode'])); ?>
                                </span>
                            </div>

                            <?php if ($item['mode'] == 'online_audio' && $item['audio_path']): ?>
                                <div class="mt-3 pt-3 border-t border-slate-50">
                                    <audio src="/uploads/audio/<?php echo $item['audio_path']; ?>" controls
                                        class="w-full h-8 scale-90 -ml-4"></audio>
                                </div>
                            <?php endif; ?>

                            <?php if ($item['guru_name']): ?>
                                <p class="mt-2 text-[10px] text-slate-500 italic">Oleh:
                                    <?php echo $item['guru_name']; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>