class QuranViewer {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        this.options = {
            fontSize: options.fontSize || 24,
            showTranslation: options.showTranslation !== false,
            ...options
        };
        this.data = [];
    }

    async load(surahId, from = null, to = null) {
        this.container.innerHTML = '<div class="p-8 text-center text-slate-400"><i class="fas fa-spinner fa-spin mr-2"></i> Memuat Ayat...</div>';
        
        try {
            const url = `/api/quran/surah/${surahId}?from=${from || ''}&to=${to || ''}`;
            const response = await fetch(url);
            const result = await response.json();
            this.data = result.data;
            this.render();
        } catch (error) {
            this.container.innerHTML = '<div class="p-8 text-center text-red-500">Gagal memuat Quran. Silakan coba lagi.</div>';
        }
    }

    render() {
        if (!this.data || this.data.length === 0) return;

        let html = `<div class="space-y-8" style="font-size: ${this.options.fontSize}px text-right">`;
        
        this.data.forEach(ayat => {
            html += `
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <span class="w-8 h-8 flex items-center justify-center bg-emerald-50 text-emerald-600 rounded-full text-xs font-bold ring-1 ring-emerald-100">
                            ${ayat.ayah_number}
                        </span>
                        <p class="text-right font-arabic leading-[2.5] text-slate-800" style="font-size: 1.5em; direction: rtl;">
                            ${ayat.text_ar}
                        </p>
                    </div>
                    ${this.options.showTranslation ? `
                        <div class="mt-4 pt-4 border-t border-slate-50 text-slate-600 text-sm leading-relaxed" style="font-size: 14px; direction: ltr;">
                            ${ayat.text_id}
                        </div>
                    ` : ''}
                </div>
            `;
        });

        html += '</div>';
        this.container.innerHTML = html;
    }

    setFontSize(size) {
        this.options.fontSize = size;
        this.render();
    }

    toggleTranslation() {
        this.options.showTranslation = !this.options.showTranslation;
        this.render();
    }
}
