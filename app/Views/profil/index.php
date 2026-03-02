<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<header class="relative bg-gradient-to-br from-primary via-blue-500 to-blue-600 pt-8 md:pt-6 pb-24 md:pb-20 px-6 md:px-10 rounded-b-[2.5rem] md:rounded-none md:rounded-bl-[2.5rem] shadow-lg shadow-blue-100 dark:shadow-none overflow-hidden flex-shrink-0">
    <div class="absolute -right-6 -top-6 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
    <div class="absolute left-10 bottom-0 w-24 h-24 bg-white/5 rounded-full blur-xl"></div>
    
    <div class="relative z-10 flex items-center justify-between mb-2 text-white">
        <h1 class="font-bold text-xl md:text-2xl">Profil Bunda</h1>
        <button class="text-white hover:bg-white/20 p-2.5 rounded-full transition active:scale-95">
            <span class="material-symbols-outlined">settings</span>
        </button>
    </div>
</header>

<div class="flex-1 overflow-y-auto no-scrollbar -mt-16 md:-mt-12 px-6 md:px-10 pb-32 md:pb-10 relative z-20">
    <div class="max-w-4xl mx-auto">
        
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 mb-8">
            <div class="relative">
                <div class="size-24 md:size-28 rounded-full bg-slate-100 border-4 border-white dark:border-slate-800 shadow-md overflow-hidden flex items-center justify-center text-slate-400">
                    <span class="material-symbols-outlined text-6xl font-variation-fill">face_3</span>
                </div>
                <button class="absolute bottom-0 right-0 bg-primary text-white p-2 rounded-full shadow-lg hover:bg-primary-dark transition active:scale-90">
                    <span class="material-symbols-outlined text-sm">edit</span>
                </button>
            </div>
            
            <div class="text-center md:text-left flex-1">
                <h2 class="text-2xl font-bold text-slate-800 dark:text-white mb-1">Bunda Sarah</h2>
                <p class="text-slate-500 text-sm mb-3">Ibu Rumah Tangga • 28 Tahun</p>
                <div class="inline-flex items-center gap-1.5 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 text-xs font-bold px-3 py-1.5 rounded-full border border-green-100 dark:border-green-800/50">
                    <span class="material-symbols-outlined text-[14px]">check_circle</span>
                    Kehamilan Aktif (Trimester 2)
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                <div class="flex items-center justify-between mb-5 border-b border-slate-100 dark:border-slate-700 pb-3">
                    <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary font-variation-fill">person</span> Data Diri
                    </h3>
                    <button class="text-primary text-xs font-bold hover:underline">Edit</button>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Nomor Telepon / WhatsApp</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">0812-3456-7890</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Alamat Lengkap</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Jl. Mawar No. 123, Banjarmasin</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-slate-400 font-medium mb-0.5">Jumlah Anak</p>
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">1 (Satu)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700 p-6">
                <div class="flex items-center justify-between mb-5 border-b border-slate-100 dark:border-slate-700 pb-3">
                    <h3 class="font-bold text-slate-800 dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-rose-500 font-variation-fill">favorite</span> Info Terdaftar
                    </h3>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Puskesmas Rujukan</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Puskesmas Banjarmasin Selatan</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Nomor Buku KIA</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">KIA-2026-09876</p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-medium mb-0.5">Bergabung Sejak</p>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">12 Januari 2026</p>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="mt-8">
            <a href="<?= base_url('login') ?>" onclick="alert('Bunda berhasil keluar dari sistem.');" class="w-full md:w-auto md:min-w-[200px] md:float-right bg-rose-50 dark:bg-rose-900/20 text-rose-600 dark:text-rose-400 hover:bg-rose-100 font-bold py-4 px-8 rounded-2xl shadow-sm transition-transform active:scale-95 flex items-center justify-center gap-2 border border-rose-100 dark:border-rose-900/50">
                <span class="material-symbols-outlined">logout</span>
                <span>Keluar Akun</span>
            </a>
            <div class="clear-both"></div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>