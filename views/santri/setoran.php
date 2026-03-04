<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <a href="/santri/dashboard"
            class="w-10 h-10 bg-white border border-slate-100 text-slate-600 rounded-xl flex items-center justify-center">
            <i class="fas fa-chevron-left text-xs"></i>
        </a>
        <h2 class="font-bold text-slate-800">Setoran Hafalan Online</h2>
        <div class="w-10"></div>
    </div>

    <!-- Step Indicator -->
    <div class="flex justify-between items-center px-4">
        <div id="step-1-dot"
            class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs ring-4 ring-emerald-50">
            1</div>
        <div class="flex-1 h-1 bg-emerald-100 mx-2 rounded-full"></div>
        <div id="step-2-dot"
            class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold text-xs">
            2</div>
        <div class="flex-1 h-1 bg-slate-100 mx-2 rounded-full"></div>
        <div id="step-3-dot"
            class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center font-bold text-xs">
            3</div>
    </div>

    <!-- Step 1: Selection -->
    <div id="step-1" class="space-y-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800">Pilih Surah & Ayat</h3>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Pilih Surah</label>
                <select id="surah-select"
                    class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none transition appearance-none bg-slate-50">
                    <option value="">-- Pilih Surah --</option>
                    <!-- Will be populated by JS -->
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Ayat Dari</label>
                    <input type="number" id="ayat-from" placeholder="1"
                        class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Sampai</label>
                    <input type="number" id="ayat-to" placeholder="10"
                        class="w-full p-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none bg-slate-50">
                </div>
            </div>
        </div>
        <button onclick="goToStep(2)"
            class="w-full py-4 bg-emerald-600 text-white font-bold rounded-2xl shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition active:scale-95">
            Lanjut ke Bacaan
        </button>
    </div>

    <!-- Step 2: Viewer -->
    <div id="step-2" class="hidden space-y-6">
        <div class="flex justify-between items-center mb-2 px-1">
            <button onclick="viewer.setFontSize(viewer.options.fontSize - 2)"
                class="w-8 h-8 bg-slate-100 rounded-lg text-slate-600"><i class="fas fa-minus text-xs"></i></button>
            <span class="text-xs font-bold text-slate-500 uppercase">Quran Viewer</span>
            <button onclick="viewer.setFontSize(viewer.options.fontSize + 2)"
                class="w-8 h-8 bg-slate-100 rounded-lg text-slate-600"><i class="fas fa-plus text-xs"></i></button>
        </div>

        <div id="quran-container" class="max-h-[50vh] overflow-y-auto space-y-4 pr-2">
            <!-- Quran content will be here -->
        </div>

        <button onclick="goToStep(3)"
            class="w-full py-4 bg-emerald-600 text-white font-bold rounded-2xl shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition active:scale-95">
            Siap Rekam Hafalan
        </button>
    </div>

    <!-- Step 3: Recorder -->
    <div id="step-3" class="hidden space-y-8">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center">
            <div id="recording-status" class="text-slate-400 mb-6 text-sm font-medium">Klik tombol untuk mulai rekam
            </div>

            <!-- Record Button Interface -->
            <div class="flex justify-center items-center py-6">
                <button id="record-btn"
                    class="w-24 h-24 bg-red-500 text-white rounded-full flex items-center justify-center shadow-xl shadow-red-100 border-8 border-red-50 transition transform active:scale-90">
                    <i class="fas fa-microphone text-3xl"></i>
                </button>
            </div>

            <div id="preview-area" class="hidden mt-6 pt-6 border-t border-slate-100 space-y-4">
                <audio id="audio-preview" controls class="w-full rounded-xl"></audio>
                <div class="flex space-x-3">
                    <button onclick="resetRecording()"
                        class="flex-1 py-3 bg-slate-100 text-slate-600 font-bold rounded-xl text-sm">Ulang
                        Rekam</button>
                    <button id="submit-btn" disabled
                        class="flex-1 py-3 bg-emerald-600 text-white font-bold rounded-xl text-sm opacity-50 cursor-not-allowed">Kirim
                        Setoran</button>
                </div>
                <p id="preview-msg" class="text-[10px] text-orange-500 font-bold">* Putar rekaman minimal sekali sebelum
                    bisa kirim</p>
            </div>
        </div>
    </div>
</div>

<script>
    let viewer;
    let mediaRecorder;
    let audioChunks = [];
    let hasPreviewed = false;

    window.onload = async () => {
        viewer = new QuranViewer('quran-container', { fontSize: 24 });

        // Populate Surahs
        const res = await fetch('/api/quran/surahs');
        const data = await res.json();
        const select = document.getElementById('surah-select');
        data.data.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = `${s.id}. ${s.name_id}`;
            select.appendChild(opt);
        });
    };

    function goToStep(step) {
        document.getElementById('step-1').classList.add('hidden');
        document.getElementById('step-2').classList.add('hidden');
        document.getElementById('step-3').classList.add('hidden');

        document.getElementById(`step-${step}`).classList.remove('hidden');

        // Update dots
        for (let i = 1; i <= 3; i++) {
            const dot = document.getElementById(`step-${i}-dot`);
            if (i < step) {
                dot.classList.remove('bg-emerald-600', 'bg-slate-100', 'ring-emerald-50');
                dot.classList.add('bg-emerald-100', 'text-emerald-600');
                dot.innerHTML = '<i class="fas fa-check"></i>';
            } else if (i === step) {
                dot.classList.remove('bg-emerald-100', 'bg-slate-100', 'text-slate-400');
                dot.classList.add('bg-emerald-600', 'text-white', 'ring-emerald-50');
                dot.innerHTML = i;
            } else {
                dot.classList.remove('bg-emerald-100', 'bg-emerald-600', 'text-white', 'ring-emerald-50');
                dot.classList.add('bg-slate-100', 'text-slate-400');
                dot.innerHTML = i;
            }
        }

        if (step === 2) {
            const surahId = document.getElementById('surah-select').value;
            const from = document.getElementById('ayat-from').value;
            const to = document.getElementById('ayat-to').value;
            viewer.load(surahId, from, to);
        }
    }

    // Recorder Logic (Simplified for demonstration)
    const recordBtn = document.getElementById('record-btn');
    const audioPreview = document.getElementById('audio-preview');
    const submitBtn = document.getElementById('submit-btn');

    recordBtn.onclick = async () => {
        if (!mediaRecorder || mediaRecorder.state === 'inactive') {
            const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
            mediaRecorder = new MediaRecorder(stream);

            mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
            mediaRecorder.onstop = () => {
                const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                const url = URL.createObjectURL(audioBlob);
                audioPreview.src = url;
                document.getElementById('preview-area').classList.remove('hidden');
            };

            audioChunks = [];
            mediaRecorder.start();
            recordBtn.classList.add('animate-pulse');
            document.getElementById('recording-status').textContent = 'Merekam...';
            document.getElementById('recording-status').classList.replace('text-slate-400', 'text-red-500');
        } else {
            mediaRecorder.stop();
            recordBtn.classList.remove('animate-pulse');
            document.getElementById('recording-status').textContent = 'Rekaman Selesai';
            document.getElementById('recording-status').classList.replace('text-red-500', 'text-emerald-600');
        }
    };

    audioPreview.onplay = () => {
        hasPreviewed = true;
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        document.getElementById('preview-msg').classList.add('hidden');
    };

    function resetRecording() {
        document.getElementById('preview-area').classList.add('hidden');
        hasPreviewed = false;
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }
</script>