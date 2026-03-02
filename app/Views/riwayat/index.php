<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<header class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 pt-8 pb-4 px-6 md:px-10 flex items-center gap-4 flex-shrink-0 relative z-20">
    <a href="<?= base_url('/') ?>" class="size-10 rounded-full bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition">
        <span class="material-symbols-outlined">arrow_back</span>
    </a>
    <div>
        <h1 class="font-bold text-xl text-slate-800 dark:text-white">Riwayat Medis</h1>
        <p class="text-xs text-slate-500">Lengkapi data Pra-Kehamilan hingga Persalinan</p>
    </div>
</header>

<div class="flex-1 overflow-y-auto no-scrollbar p-6 md:p-10 relative z-10 pb-32">
    <div class="max-w-5xl mx-auto">
        <form onsubmit="event.preventDefault(); alert('Yeay! Data Riwayat Bunda berhasil disimpan.'); window.location.href='<?= base_url('/') ?>';" class="space-y-8">

            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 md:p-8">
                <h2 class="font-bold text-lg text-primary flex items-center gap-2 mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">
                    <span class="material-symbols-outlined font-variation-fill">pregnant_woman</span>
                    Riwayat Pra Kehamilan
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">BB Sebelum Hamil (kg)</label>
                        <input type="number" class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-700 focus:ring-primary focus:border-primary" placeholder="Misal: 55">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Riwayat Abortus (Keguguran)?</label>
                        <select class="w-full rounded-xl border-slate-200 bg-slate-50 text-slate-700 focus:ring-primary focus:border-primary">
                            <option value="tidak">Tidak</option>
                            <option value="ya">Ya</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Riwayat Penyakit (Pilih jika ada)</label>
                        <div class="flex flex-wrap gap-4">
                            <label class="flex items-center gap-2"><input type="checkbox" class="rounded text-primary focus:ring-primary"> <span class="text-sm">Hipertensi</span></label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="rounded text-primary focus:ring-primary"> <span class="text-sm">Diabetes</span></label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="rounded text-primary focus:ring-primary"> <span class="text-sm">Asma</span></label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="rounded text-primary focus:ring-primary"> <span class="text-sm">Jantung</span></label>
                            <label class="flex items-center gap-2"><input type="checkbox" class="rounded text-primary focus:ring-primary"> <span class="text-sm">Ginjal</span></label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 md:p-8">
                <h2 class="font-bold text-lg text-rose-500 flex items-center gap-2 mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">
                    <span class="material-symbols-outlined font-variation-fill">monitor_heart</span>
                    Riwayat Kehamilan Saat Ini
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kehamilan Ke-</label>
                        <input type="number" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary" placeholder="1">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Umur Kehamilan (Minggu)</label>
                        <input type="number" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Berat Badan Sekarang (kg)</label>
                        <input type="number" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary" placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Ukuran LiLA (cm)</label>
                        <input type="number" step="0.1" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary" placeholder="0.0">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Kadar Hb (g/dL)</label>
                        <input type="number" step="0.1" class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary" placeholder="0.0">
                    </div>
                    
                    <div class="space-y-4 md:col-span-2 pt-4 border-t border-slate-100">
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl">
                            <span class="text-sm font-medium">Kunjungan ANC Teratur?</span>
                            <select class="rounded-lg border-slate-200 text-sm"><option value="ya">Ya</option><option value="tidak">Tidak</option></select>
                        </div>
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl">
                            <span class="text-sm font-medium">Konsumsi Tablet Tambah Darah Teratur?</span>
                            <select class="rounded-lg border-slate-200 text-sm"><option value="ya">Ya</option><option value="tidak">Tidak</option></select>
                        </div>
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-xl">
                            <span class="text-sm font-medium">Pemeriksaan HIV & HBSAG?</span>
                            <select class="rounded-lg border-slate-200 text-sm"><option value="ya">Sudah</option><option value="tidak">Belum</option></select>
                        </div>
                        <div class="flex justify-between items-center bg-rose-50 p-3 rounded-xl border border-rose-100">
                            <span class="text-sm font-bold text-rose-700">Apakah ibu bahagia dengan kehamilan sekarang?</span>
                            <select class="rounded-lg border-rose-200 text-sm text-rose-700"><option value="ya">Ya</option><option value="tidak">Tidak</option></select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 md:p-8">
                <h2 class="font-bold text-lg text-teal-500 flex items-center gap-2 mb-6 border-b border-slate-100 dark:border-slate-700 pb-4">
                    <span class="material-symbols-outlined font-variation-fill">child_friendly</span>
                    Riwayat Persalinan
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Cara Persalinan</label>
                        <select class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary">
                            <option value="normal">Normal (Pervaginam)</option>
                            <option value="sc">Sesar (SC)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Umur Kehamilan Saat Lahir</label>
                        <select class="w-full rounded-xl border-slate-200 bg-slate-50 focus:ring-primary">
                            <option value="cukup">Cukup Bulan</option>
                            <option value="kurang">Kurang Bulan (Prematur)</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Melakukan IMD (Inisiasi Menyusu Dini)?</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="imd" value="ya" class="text-primary"> <span class="text-sm">Ya</span></label>
                            <label class="flex items-center gap-2 cursor-pointer"><input type="radio" name="imd" value="tidak" class="text-primary"> <span class="text-sm">Tidak</span></label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="w-full md:w-auto bg-primary hover:bg-primary-dark text-white font-bold py-4 px-10 rounded-2xl shadow-lg transition-transform active:scale-95 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">save</span> Simpan Data Riwayat
                </button>
            </div>

        </form>
    </div>
</div>

<?= $this->endSection() ?>