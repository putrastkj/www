<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <a href="/guru/worklist"
            class="w-10 h-10 bg-white border border-slate-100 text-slate-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>
        <h2 class="font-bold text-slate-800">Setoran Tatap Muka</h2>
        <div class="w-10"></div>
    </div>

    <!-- Mode Switch -->
    <div class="bg-white p-1 rounded-2xl border border-slate-100 flex shadow-sm">
        <button onclick="switchMode('single')" id="mode-btn-single"
            class="flex-1 py-3 text-xs font-bold rounded-xl transition bg-emerald-600 text-white">Single Input</button>
        <button onclick="switchMode('mass')" id="mode-btn-mass"
            class="flex-1 py-3 text-xs font-bold rounded-xl transition text-slate-400">Mass Input</button>
    </div>

    <!-- Single Input Form -->
    <div id="mode-single" class="space-y-6">
        <form action="/guru/offline" method="POST" class="space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Pilih Santri</label>
                    <select name="santri_id" required
                        class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50 appearance-none">
                        <option value="">-- Pilih Nama Santri --</option>
                        <?php foreach ($santris as $s): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo $s['full_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Surah</label>
                    <select name="surah_number" id="offline-surah" required
                        class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50 appearance-none">
                        <!-- Populated by JS -->
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Ayat Dari</label>
                        <input type="number" name="ayat_from" required
                            class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Sampai</label>
                        <input type="number" name="ayat_to" required
                            class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Hasil Penilaian</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label
                            class="relative flex items-center p-3 border border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="status" value="reviewed_lulus" checked
                                class="w-4 h-4 text-emerald-600">
                            <span class="ml-2 text-xs font-bold">Lulus</span>
                        </label>
                        <label
                            class="relative flex items-center p-3 border border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50">
                            <input type="radio" name="status" value="reviewed_ulang" class="w-4 h-4 text-orange-600">
                            <span class="ml-2 text-xs font-bold">Ulang</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit"
                class="w-full py-4 bg-emerald-600 text-white font-bold rounded-2xl shadow-lg shadow-emerald-100 transition active:scale-95">
                Simpan Setoran Offline
            </button>
        </form>
    </div>

    <!-- Mass Input (Halaqah Mode) -->
    <div id="mode-mass" class="hidden space-y-4">
        <div class="bg-blue-600 p-6 rounded-3xl text-white shadow-lg space-y-1">
            <h3 class="font-bold text-lg">Mode Halaqah Mass Input</h3>
            <p class="text-xs text-blue-100">Gunakan untuk sesi tatap muka massal.</p>
        </div>

        <div class="space-y-3">
            <?php foreach ($santris as $s): ?>
                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-3">
                    <div
                        class="w-10 h-10 bg-slate-50 text-slate-400 rounded-lg flex items-center justify-center font-bold text-xs uppercase">
                        <?php echo substr($s['full_name'], 0, 2); ?>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xs font-bold text-slate-800">
                            <?php echo $s['full_name']; ?>
                        </h4>
                        <div class="flex space-x-2 mt-1">
                            <input type="text" placeholder="QS & Ayat"
                                class="bg-slate-50 border-none text-[10px] p-1 rounded w-20">
                            <button
                                class="bg-emerald-100 text-emerald-600 px-2 py-1 rounded text-[10px] font-bold">Lulus</button>
                            <button
                                class="bg-slate-100 text-slate-400 px-2 py-1 rounded text-[10px] font-bold">Ulang</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="w-full py-4 bg-slate-900 text-white font-bold rounded-2xl shadow-lg transition active:scale-95">
            Submit Sesi Halaqah
        </button>
    </div>
</div>

<script>
    window.onload = async () => {
        const res = await fetch('/api/quran/surahs');
        const data = await res.json();
        const select = document.getElementById('offline-surah');
        data.data.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = `${s.id}. ${s.name_id}`;
            select.appendChild(opt);
        });
    };

    function switchMode(mode) {
        document.getElementById('mode-single').classList.toggle('hidden', mode !== 'single');
        document.getElementById('mode-mass').classList.toggle('hidden', mode !== 'mass');

        document.getElementById('mode-btn-single').className = mode === 'single' ? 'flex-1 py-3 text-xs font-bold rounded-xl transition bg-emerald-600 text-white' : 'flex-1 py-3 text-xs font-bold rounded-xl transition text-slate-400';
        document.getElementById('mode-btn-mass').className = mode === 'mass' ? 'flex-1 py-3 text-xs font-bold rounded-xl transition bg-emerald-600 text-white' : 'flex-1 py-3 text-xs font-bold rounded-xl transition text-slate-400';
    }
</script>