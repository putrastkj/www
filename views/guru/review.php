<div class="h-screen flex flex-col bg-slate-50">
    <!-- Fixed Header -->
    <header class="p-6 bg-white border-b border-slate-100 flex justify-between items-center">
        <a href="/guru/worklist"
            class="w-10 h-10 bg-slate-50 text-slate-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>
        <div class="text-center">
            <h2 class="font-bold text-slate-800">
                <?php echo $setoran['santri_name']; ?>
            </h2>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Review Setoran</p>
        </div>
        <div class="w-10"></div>
    </header>

    <!-- Tabs Container -->
    <div class="flex-1 flex flex-col p-6 space-y-6 overflow-hidden">
        <!-- Tab Switches -->
        <div class="bg-white p-1 rounded-2xl border border-slate-100 flex shadow-sm">
            <button onclick="switchTab('audio')" id="tab-btn-audio"
                class="flex-1 py-2 text-xs font-bold rounded-xl transition bg-emerald-600 text-white">Tab Audio</button>
            <button onclick="switchTab('ayat')" id="tab-btn-ayat"
                class="flex-1 py-2 text-xs font-bold rounded-xl transition text-slate-400">Tab Ayat</button>
            <button onclick="switchTab('catatan')" id="tab-btn-catatan"
                class="flex-1 py-2 text-xs font-bold rounded-xl transition text-slate-400">Catatan</button>
        </div>

        <!-- Tab Content: Audio -->
        <div id="tab-audio" class="tab-pane space-y-6 flex-1 flex flex-col">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-6">
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold text-slate-500 uppercase">Audio Player</span>
                    <select id="speed-control" onchange="setPlaybackSpeed(this.value)"
                        class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border-none outline-none">
                        <option value="0.5">0.5x</option>
                        <option value="1.0" selected>1.0x</option>
                        <option value="1.5">1.5x</option>
                        <option value="2.0">2.0x</option>
                    </select>
                </div>

                <audio id="review-player" controls class="w-full">
                    <source src="/uploads/audio/<?php echo $setoran['audio_path']; ?>" type="audio/webm">
                </audio>

                <!-- Feedback Buttons -->
                <div class="grid grid-cols-2 gap-4">
                    <button onclick="setDecision('reviewed_ulang')" id="btn-ulang"
                        class="py-4 border-2 border-orange-100 text-orange-600 font-bold rounded-2xl hover:bg-orange-50 transition active:scale-95">
                        <i class="fas fa-redo-alt mr-2"></i> Ulang
                    </button>
                    <button onclick="setDecision('reviewed_lulus')" id="btn-lulus"
                        class="py-4 border-2 border-emerald-100 text-emerald-600 font-bold rounded-2xl hover:bg-emerald-50 transition active:scale-95">
                        <i class="fas fa-check mr-2"></i> Lulus
                    </button>
                </div>
            </div>
        </div>

        <!-- Tab Content: Ayat (Quran Viewer) -->
        <div id="tab-ayat" class="tab-pane hidden overflow-y-auto pr-2">
            <div id="quran-review-container"></div>
        </div>

        <!-- Tab Content: Catatan -->
        <div id="tab-catatan" class="tab-pane hidden space-y-4">
            <textarea id="summary-text" placeholder="Tulis catatan atau saran untuk santri..."
                class="w-full h-32 p-4 border border-slate-200 rounded-3xl focus:ring-2 focus:ring-emerald-500 outline-none transition text-sm bg-white shadow-sm"></textarea>

            <div class="space-y-3">
                <h4 class="text-xs font-bold text-slate-500 uppercase px-1">Timestamp Marking</h4>
                <div class="flex space-x-2">
                    <button onclick="markTimestamp()"
                        class="px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-xl truncate">Tandai di <span
                            id="current-time">00:00</span></button>
                </div>
                <div id="marks-list" class="space-y-2">
                    <!-- Marks will be added here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Submit Section -->
    <div class="p-6 bg-white border-t border-slate-100">
        <button id="final-submit" disabled
            class="w-full py-4 bg-emerald-600 text-white font-bold rounded-2xl shadow-lg opacity-50 cursor-not-allowed transition active:scale-95">
            Simpan Hasil Penilaian
        </button>
    </div>
</div>

<script>
    let viewer;
    let decision = null;
    const player = document.getElementById('review-player');

    window.onload = () => {
        viewer = new QuranViewer('quran-review-container', { fontSize: 24 });
        viewer.load(<?php echo $setoran['surah_number']; ?>, <?php echo $setoran['ayat_from']; ?>, <?php echo $setoran['ayat_to']; ?>);

        setInterval(() => {
            const time = player.currentTime;
            document.getElementById('current-time').textContent = formatTime(time);
        }, 500);
    };

    function switchTab(tab) {
        document.querySelectorAll('.tab-pane').forEach(el => el.classList.add('hidden'));
        document.getElementById('tab-' + tab).classList.remove('hidden');

        document.querySelectorAll('[id^="tab-btn-"]').forEach(el => {
            el.classList.remove('bg-emerald-600', 'text-white');
            el.classList.add('text-slate-400');
        });
        document.getElementById('tab-btn-' + tab).classList.add('bg-emerald-600', 'text-white');
        document.getElementById('tab-btn-' + tab).classList.remove('text-slate-400');
    }

    function setDecision(val) {
        decision = val;
        document.getElementById('btn-ulang').classList.remove('bg-orange-600', 'text-white', 'border-orange-600');
        document.getElementById('btn-lulus').classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600');

        if (val === 'reviewed_ulang') {
            document.getElementById('btn-ulang').classList.add('bg-orange-600', 'text-white', 'border-orange-600');
        } else {
            document.getElementById('btn-lulus').classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');
        }

        document.getElementById('final-submit').disabled = false;
        document.getElementById('final-submit').classList.remove('opacity-50', 'cursor-not-allowed');
    }

    function setPlaybackSpeed(speed) {
        player.playbackRate = parseFloat(speed);
    }

    function formatTime(sec) {
        const m = Math.floor(sec / 60);
        const s = Math.floor(sec % 60);
        return `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
    }

    function markTimestamp() {
        const time = player.currentTime;
        const list = document.getElementById('marks-list');
        const div = document.createElement('div');
        div.className = "flex items-center space-x-2 bg-slate-50 p-2 rounded-xl border border-slate-100";
        div.innerHTML = `
            <span class="text-xs font-bold text-orange-600 w-12">${formatTime(time)}</span>
            <input type="text" placeholder="Catatan kesalahan..." class="flex-1 bg-transparent border-none outline-none text-xs">
            <button onclick="this.parentElement.remove()" class="text-slate-300 hover:text-red-500"><i class="fas fa-times"></i></button>
        `;
        list.appendChild(div);
    }
</script>