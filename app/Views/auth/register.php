<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <?php $page_title = 'Registrasi'; ?>
    <?= view('partials/_auth_head', ['page_title' => $page_title]) ?>
    <style>
        /* Floating Label + Placeholder (.fl-field):
         * - State A (kosong, blur): label 15px di tengah, placeholder opacity 0
         * - State B (fokus, kosong): label naik 11.5px oranye #f97316, border 2.2px #f97316, placeholder opacity 1
         * - State C/D (terisi/autofill): label tetap naik (:not(:placeholder-shown) / :-webkit-autofill); oranye hanya saat :focus
         * - State E (dikosongkan + blur): label turun kembali ke tengah */
        .fl-field {
            position: relative;
        }
        .fl-field .fl-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
            pointer-events: none;
            z-index: 2;
            transition: color 0.15s ease-out;
        }
        .fl-field input {
            width: 100%;
            height: 56px;
            box-sizing: border-box;
            padding: 22px 12px 8px 42px;
            border: 1.5px solid #d1d5db;
            border-radius: 8px;
            background-color: #ffffff;
            color: #111827;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s ease-out, border-width 0.15s ease-out;
        }
        .fl-field--pw input {
            padding-right: 44px;
        }
        .fl-field input::placeholder {
            color: #9ca3af;
            opacity: 0;
            transition: opacity 0.15s ease-out;
        }
        .fl-field input:focus::placeholder {
            opacity: 1;
        }
        .fl-field input:focus {
            border-color: #f97316;
            border-width: 2.2px;
        }
        .fl-field label {
            position: absolute;
            left: 42px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            color: #6b7280;
            background-color: transparent;
            padding: 0;
            pointer-events: none;
            z-index: 2;
            line-height: 1;
            transition:
                top 0.24s cubic-bezier(0, 0, 0.2, 1),
                left 0.24s cubic-bezier(0, 0, 0.2, 1),
                transform 0.24s cubic-bezier(0, 0, 0.2, 1),
                font-size 0.24s cubic-bezier(0, 0, 0.2, 1),
                color 0.24s cubic-bezier(0, 0, 0.2, 1),
                background-color 0.24s cubic-bezier(0, 0, 0.2, 1);
        }
        .fl-field input:focus ~ label,
        .fl-field input:not(:placeholder-shown) ~ label,
        .fl-field input:-webkit-autofill ~ label {
            top: 0;
            left: 10px;
            transform: translateY(-50%);
            font-size: 11.5px;
            font-weight: 600;
            padding: 0 4px;
            background-color: #ffffff;
        }
        .fl-field input:focus ~ label {
            color: #f97316;
        }
        .fl-field input:focus ~ .fl-icon {
            color: #f97316;
        }
        .fl-field input:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            background-color: #f9fafb;
        }
        .fl-field input:disabled ~ label {
            opacity: 0.6;
        }
        .fl-field.is-error input {
            border-color: #ef4444;
        }
        .fl-field.is-error label {
            color: #ef4444;
        }
        html.dark .fl-field input {
            background-color: #111827;
            border-color: #374151;
            color: #f9fafb;
        }
        html.dark .fl-field input:focus {
            border-color: #f97316;
        }
        html.dark .fl-field input:focus ~ label,
        html.dark .fl-field input:not(:placeholder-shown) ~ label,
        html.dark .fl-field input:-webkit-autofill ~ label {
            background-color: #111827;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-950 min-h-screen flex items-center justify-center relative overflow-x-hidden selection:bg-brand-500/20 selection:text-brand-600 px-4 py-10">

    <!-- Decorative Gradient Background Glows -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute -top-[10%] -left-[10%] w-[50vw] h-[50vw] max-w-[500px] max-h-[500px] bg-brand-500/10 dark:bg-brand-500/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[45vw] h-[45vw] max-w-[450px] max-h-[450px] bg-emerald-500/10 dark:bg-emerald-500/5 rounded-full blur-3xl"></div>
    </div>

    <?php
    $schoolLogo = $web_logo ?? null;
    $hasLogo    = !empty($schoolLogo) && is_file(FCPATH . 'uploads/logo/' . $schoolLogo);
    ?>

    <!-- Main Register Card -->
    <div class="w-full max-w-lg bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl rounded-3xl border border-gray-200/80 dark:border-gray-800 p-8 sm:p-10 shadow-theme-md relative z-10">

        <!-- Header & Logo -->
        <div class="text-center mb-8">
            <?php if ($hasLogo): ?>
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-white dark:bg-gray-800 p-2 mb-4 shadow-theme-xs border border-gray-200/80 dark:border-gray-700">
                    <img src="<?= base_url('uploads/logo/' . esc($schoolLogo, 'url')) ?>" alt="Logo Sekolah" class="h-full w-full object-contain" width="64" height="64" loading="eager">
                </div>
            <?php else: ?>
                <div class="inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400 mb-4 shadow-theme-xs border border-brand-200/40 dark:border-brand-500/20">
                    <span class="material-symbols-outlined text-3xl">person_add</span>
                </div>
            <?php endif; ?>
            <h1 class="heading-font text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                Registrasi Calon Siswa
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm mt-1.5 font-medium">
                Buat akun pendaftaran peserta didik baru di <?= esc($app_alias ?? 'PPDB') ?>
            </p>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 dark:bg-red-500/10 dark:border-red-500/20 dark:text-red-400 px-4 py-3 rounded-2xl mb-5 text-xs" role="alert">
                <p class="font-bold mb-1">Terdapat kesalahan pengisian:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 dark:bg-red-500/10 dark:border-red-500/20 dark:text-red-400 px-4 py-3 rounded-2xl mb-5 text-xs" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Register Form -->
        <form action="<?= base_url('auth/doRegister') ?>" method="post" class="space-y-4" autocomplete="off">
            <?= csrf_field() ?>

            <!-- Pilihan Jenis Pendaftaran -->
            <?php $jenisPendaftaran = old('jenis_pendaftaran', 'baru'); ?>
            <div>
                <label class="block text-gray-700 dark:text-gray-300 text-xs font-bold uppercase tracking-wider mb-2">
                    Jenis Pendaftaran <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-3">
                    <!-- Siswa Baru -->
                    <label class="relative cursor-pointer select-none">
                        <input type="radio" name="jenis_pendaftaran" value="baru" class="peer sr-only"
                               <?= $jenisPendaftaran === 'baru' ? 'checked' : '' ?>>
                        <div class="flex flex-col items-center gap-1.5 p-4 rounded-2xl border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:peer-checked:bg-brand-500/10 peer-checked:ring-4 peer-checked:ring-brand-500/10 transition-all">
                            <span class="material-symbols-outlined text-2xl text-gray-400 peer-checked:text-brand-600 dark:peer-checked:text-brand-400">person_add</span>
                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">Siswa Baru</span>
                            <span class="text-[10px] text-gray-400 text-center leading-tight">Mendaftar sebagai calon peserta didik baru</span>
                        </div>
                    </label>
                    <!-- Siswa Pindahan -->
                    <label class="relative cursor-pointer select-none">
                        <input type="radio" name="jenis_pendaftaran" value="pindahan" class="peer sr-only"
                               <?= $jenisPendaftaran === 'pindahan' ? 'checked' : '' ?>>
                        <div class="flex flex-col items-center gap-1.5 p-4 rounded-2xl border-2 border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 dark:peer-checked:bg-emerald-500/10 peer-checked:ring-4 peer-checked:ring-emerald-500/10 transition-all">
                            <span class="material-symbols-outlined text-2xl text-gray-400 peer-checked:text-emerald-600 dark:peer-checked:text-emerald-400">swap_horiz</span>
                            <span class="text-xs font-bold text-gray-700 dark:text-gray-300">Siswa Pindahan</span>
                            <span class="text-[10px] text-gray-400 text-center leading-tight">Pindah dari sekolah & bawa surat pindah</span>
                        </div>
                    </label>
                </div>

                <!-- Info tambahan jika memilih pindahan -->
                <div id="infoPindahan" class="mt-3 <?= $jenisPendaftaran === 'pindahan' ? '' : 'hidden' ?>">
                    <div class="flex gap-2.5 bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-2xl text-xs">
                        <span class="material-symbols-outlined text-base shrink-0 mt-0.5">info</span>
                        <div class="space-y-1">
                            <p class="font-bold">Khusus siswa pindahan</p>
                            <p class="leading-relaxed">Masukkan data sekolah asal tempat siswa menempuh pendidikan sebelumnya. Siapkan dokumen: <b>surat pindah dari sekolah asal, surat pindah Dapodik/EMIS, KK</b>, ijazah/SKL, rapor terakhir, dan pas foto.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NISN -->
            <div>
                <div class="fl-field">
                    <input type="text" id="nisn" name="nisn" value="<?= old('nisn') ?>" required maxlength="10" inputmode="numeric" pattern="[0-9]{10}" autocomplete="off" placeholder="contoh: 0071234567" class="font-mono">
                    <label for="nisn">NISN <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">badge</span>
                </div>
                <div class="flex items-center justify-between mt-1.5">
                    <p class="text-[11px] text-gray-400">NISN berupa 10 digit angka valid.</p>
                    <a href="https://nisn.data.kemendikdasmen.go.id/" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 text-xs text-brand-600 dark:text-brand-400 hover:underline font-semibold">
                        <span>Cari NISN</span>
                        <span class="material-symbols-outlined text-xs">open_in_new</span>
                    </a>
                </div>
            </div>

            <!-- Nama Lengkap -->
            <div class="fl-field">
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" required autocomplete="off" placeholder="contoh: Budi Santoso">
                <label for="nama_lengkap">Nama Lengkap <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">person</span>
            </div>

            <!-- Email & No HP Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="fl-field">
                    <input type="email" id="email" name="email" value="<?= old('email') ?>" required autocomplete="off" placeholder="contoh: budi@gmail.com">
                    <label for="email">Email Aktif <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">mail</span>
                </div>

                <div class="fl-field">
                    <input type="tel" id="no_hp" name="no_hp" value="<?= old('no_hp') ?>" required inputmode="numeric" autocomplete="off" placeholder="contoh: 081234567890" class="font-mono">
                    <label for="no_hp">No. HP / WhatsApp <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">call</span>
                </div>
            </div>

            <!-- Password & Confirm Password Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="fl-field fl-field--pw">
                    <input type="password" id="password" name="password" required minlength="6" autocomplete="new-password" placeholder="minimal 6 karakter">
                    <label for="password">Password <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">lock</span>
                    <button type="button" onclick="togglePassword('password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1 flex items-center justify-center transition-colors focus:outline-none z-10" title="Lihat Password">
                        <span class="material-symbols-outlined text-lg">visibility_off</span>
                    </button>
                </div>

                <div class="fl-field fl-field--pw">
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6" autocomplete="new-password" placeholder="ketik ulang password">
                    <label for="confirm_password">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">lock_reset</span>
                    <button type="button" onclick="togglePassword('confirm_password', this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1 flex items-center justify-center transition-colors focus:outline-none z-10" title="Lihat Password">
                        <span class="material-symbols-outlined text-lg">visibility_off</span>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full bg-brand-500 hover:bg-brand-600 text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-200 shadow-md shadow-brand-500/25 active:scale-[0.98] flex items-center justify-center gap-2 text-sm mt-4 cursor-pointer">
                <span id="btnRegisterLabel">Daftar Calon Siswa Sekarang</span>
                <span class="material-symbols-outlined text-base">arrow_forward</span>
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100 dark:border-gray-800 text-center">
            <p class="text-gray-600 dark:text-gray-400 text-xs sm:text-sm">
                Sudah memiliki akun terdaftar?
                <a href="<?= base_url('/login') ?>" class="text-brand-500 hover:text-brand-600 dark:text-brand-400 font-bold transition-colors">
                    Login di sini
                </a>
            </p>
        </div>

        <div class="text-center mt-4">
            <a href="<?= base_url('/') ?>" class="inline-flex items-center justify-center gap-1.5 text-xs text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200 font-semibold transition-colors bg-gray-50 dark:bg-gray-800 px-3.5 py-2 rounded-xl border border-gray-200 dark:border-gray-700">
                <span class="material-symbols-outlined text-sm">home</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>

    <?= view('partials/sweetalert') ?>
    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('span');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }

        // Toggle info pindahan & label tombol sesuai pilihan jenis pendaftaran
        document.addEventListener('DOMContentLoaded', function () {
            const radios = document.querySelectorAll('input[name="jenis_pendaftaran"]');
            const infoPindahan = document.getElementById('infoPindahan');
            const btnLabel = document.getElementById('btnRegisterLabel');
            if (!radios.length || !btnLabel) return;

            function update() {
                const isPindahan = document.querySelector('input[name="jenis_pendaftaran"]:checked').value === 'pindahan';
                if (infoPindahan) {
                    infoPindahan.classList.toggle('hidden', !isPindahan);
                }
                btnLabel.textContent = isPindahan ? 'Daftar Siswa Pindahan Sekarang' : 'Daftar Calon Siswa Sekarang';
            }
            radios.forEach(r => r.addEventListener('change', update));
            update();
        });
    </script>
</body>

</html>
