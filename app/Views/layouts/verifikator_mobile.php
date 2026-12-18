<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script>
        (function() {
            var params = new URLSearchParams(window.location.search);
            if (params.get('view') === 'mobile') {
                try {
                    sessionStorage.setItem('verifikator_force_mobile', '1');
                    sessionStorage.removeItem('verifikator_force_desktop');
                } catch (e) {}
                return;
            }
            var isMobileUA = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
            try {
                if (!isMobileUA && window.innerWidth >= 768 && sessionStorage.getItem('verifikator_force_mobile') !== '1') {
                    window.location.replace('<?= base_url('verifikator/dashboard') ?>');
                }
            } catch (e) {}
        })();
    </script>
    <script>
        (function() {
            try {
                if (localStorage.getItem('darkMode') === 'true') {
                    document.documentElement.classList.add('dark');
                    document.documentElement.style.colorScheme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.style.colorScheme = 'light';
                }
            } catch (e) {}
        })();
    </script>
    <title><?= $this->renderSection('title') ?> - Verifikator Mobile</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>?v=<?= @filemtime(FCPATH . 'favicon.ico') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/floating-label.css') ?>?v=<?= @filemtime(FCPATH . 'css/floating-label.css') ?>">
    <script defer src="<?= base_url('assets/tailadmin/js/tailadmin.js') ?>"></script>
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .vm-bg { background: linear-gradient(180deg, #EEF2FF 0%, #F5F7FF 220px, #F8FAFC 100%); }
        html.dark .vm-bg { background: linear-gradient(180deg, #1E1B4B 0%, #111827 220px, #0F172A 100%); }
        .vm-active { color: #5B5FEF !important; font-weight: 700; }
        .vm-fab {
            width: 52px;
            height: 52px;
            background-color: #5B5FEF;
            color: #FFFFFF;
            box-shadow: 0 8px 20px rgba(91, 95, 239, 0.4);
        }
    </style>
    <?= $this->renderSection('head') ?>
</head>

<body
    x-data="{
        darkMode: localStorage.getItem('darkMode') === 'true'
    }"
    x-init="
        $watch('darkMode', val => {
            localStorage.setItem('darkMode', JSON.stringify(val));
            document.documentElement.classList.toggle('dark', val);
            document.documentElement.style.colorScheme = val ? 'dark' : 'light';
        });
    "
    class="min-h-screen vm-bg text-slate-900 dark:text-gray-100 antialiased"
>
    <div class="mx-auto min-h-screen max-w-md vm-bg pb-24 relative">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="mx-4 mt-3 rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:border-emerald-800 dark:text-emerald-300 flex items-center gap-2">
                <span class="material-symbols-outlined text-base">check_circle</span>
                <span><?= esc(session()->getFlashdata('success')) ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="mx-4 mt-3 rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700 dark:bg-red-500/15 dark:border-red-800 dark:text-red-300 flex items-center gap-2">
                <span class="material-symbols-outlined text-base">error</span>
                <span><?= esc(session()->getFlashdata('error')) ?></span>
            </div>
        <?php endif; ?>

        <main>
            <?= $this->renderSection('content') ?>
        </main>

        <!-- Fixed Bottom Navigation Bar -->
        <?php $tab = $activeTab ?? 'beranda'; ?>
        <nav aria-label="Navigasi Mobile Verifikator" class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/80 dark:bg-gray-800/95 dark:border-gray-700/80 px-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] pt-1.5 shadow-[0_-6px_24px_rgba(15,23,42,0.06)]">
            <div class="grid grid-cols-5 items-end">
                <a href="<?= base_url('verifikator/mobile') ?>" class="flex flex-col items-center justify-center py-1 gap-0.5 <?= $tab === 'beranda' ? 'vm-active' : 'text-slate-400 dark:text-gray-400 font-medium' ?>">
                    <span class="material-symbols-outlined text-[22px]">home</span>
                    <span class="text-[11px]">Beranda</span>
                </a>

                <a href="<?= base_url('verifikator/mobile/berkas') ?>" class="flex flex-col items-center justify-center py-1 gap-0.5 <?= $tab === 'berkas' ? 'vm-active' : 'text-slate-400 dark:text-gray-400 font-medium' ?>">
                    <span class="material-symbols-outlined text-[22px]">fact_check</span>
                    <span class="text-[11px]">Berkas</span>
                </a>

                <div class="flex flex-col items-center justify-center -mt-6">
                    <a href="<?= base_url('verifikator/mobile/siswa/create') ?>" title="Daftarkan Siswa Baru" class="vm-fab flex items-center justify-center rounded-full active:scale-95 transition-transform ring-4 ring-white dark:ring-gray-900">
                        <span class="material-symbols-outlined" style="font-size:26px;color:#ffffff;line-height:1;">add</span>
                    </a>
                </div>

                <a href="<?= base_url('verifikator/mobile/siswa') ?>" class="flex flex-col items-center justify-center py-1 gap-0.5 <?= $tab === 'siswa' ? 'vm-active' : 'text-slate-400 dark:text-gray-400 font-medium' ?>">
                    <span class="material-symbols-outlined text-[22px]">groups</span>
                    <span class="text-[11px]">Siswa</span>
                </a>

                <a href="<?= base_url('verifikator/mobile/profil') ?>" class="flex flex-col items-center justify-center py-1 gap-0.5 <?= $tab === 'profil' ? 'vm-active' : 'text-slate-400 dark:text-gray-400 font-medium' ?>">
                    <span class="material-symbols-outlined text-[22px]">person</span>
                    <span class="text-[11px]">Profil</span>
                </a>
            </div>
        </nav>
    </div>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
