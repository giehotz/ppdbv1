<!-- Tab: Data Diri -->
<div id="content-dataDiri" class="tab-content space-y-6">
    <!-- Tab Header & Quick Unlock Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 pb-2 border-b border-gray-100 dark:border-gray-800">
        <div>
            <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400">
                    <span class="material-symbols-outlined text-lg">badge</span>
                </span>
                <span>Data Pribadi Siswa</span>
            </h3>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pastikan identitas kependudukan siswa sesuai dengan Kartu Keluarga &amp; Akta Kelahiran.</p>
        </div>
        
        <?php if ($isFinal): ?>
            <div class="flex items-center gap-2.5 flex-wrap">
                <?php if (!isset($pendingRequest) || !$pendingRequest): ?>
                    <button type="button" onclick="requestUnlock()" class="inline-flex items-center gap-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold py-2 px-3.5 shadow-sm transition duration-200">
                        <span class="material-symbols-outlined text-sm">lock_open</span>
                        <span>Ajukan Buka Kunci</span>
                    </button>
                <?php endif; ?>

                <div class="flex flex-col items-end">
                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400 border border-red-200 dark:border-red-900/50 text-[10px] font-bold px-3 py-1">
                        <span class="material-symbols-outlined text-xs">lock</span> Data Terkunci (Final)
                    </span>
                    <?php if (isset($pendingRequest) && $pendingRequest): ?>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400 border border-amber-200 dark:border-amber-900/50 text-[10px] font-semibold px-2.5 py-0.5 mt-1">
                            <span class="material-symbols-outlined text-xs">hourglass_top</span> Menunggu Persetujuan
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Section 1: Identitas Pokok & Kependudukan -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">fingerprint</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">1. Identitas Pokok &amp; Kependudukan</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- NISN (Readonly) -->
            <div>
                <div class="fl-field">
                    <input type="text" id="dd_nisn" name="nisn" value="<?= esc($siswa['nisn'] ?? '', 'attr') ?>" class="font-mono font-bold" placeholder=" " readonly>
                    <label for="dd_nisn">NISN <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon">tag</span>
                </div>
                <p class="mt-1 inline-flex items-center gap-0.5 text-[10px] font-semibold text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-xs">lock</span> Terkunci Otomatis
                </p>
            </div>

            <!-- NIK -->
            <div class="fl-field">
                <input type="text" id="dd_nik" name="nik" value="<?= esc($siswa['nik'] ?? '', 'attr') ?>" maxlength="16" class="font-mono" placeholder="contoh: 1806010101010001">
                <label for="dd_nik">NIK (16 Digit) <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">credit_card</span>
            </div>

            <!-- Nama Lengkap Siswa -->
            <div class="md:col-span-2 fl-field">
                <input type="text" id="dd_nama_lengkap" name="nama_lengkap" value="<?= esc($siswa['nama_lengkap'] ?? '', 'attr') ?>" class="font-medium" placeholder="contoh: Budi Santoso">
                <label for="dd_nama_lengkap">Nama Lengkap Siswa <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">person</span>
            </div>

            <!-- Jenis Kelamin -->
            <div class="fl-field">
                <select id="dd_jk" name="jk" class="cursor-pointer">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="L" <?= ($siswa['jk'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= ($siswa['jk'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
                <label for="dd_jk">Jenis Kelamin <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">wc</span>
            </div>

            <!-- Agama -->
            <div class="fl-field">
                <select id="dd_agama" name="agama" class="cursor-pointer">
                    <option value="">-- Pilih Agama --</option>
                    <option value="Islam" <?= ($siswa['agama'] ?? '') == 'Islam' ? 'selected' : '' ?>>Islam</option>
                    <option value="Kristen" <?= ($siswa['agama'] ?? '') == 'Kristen' ? 'selected' : '' ?>>Kristen</option>
                    <option value="Katolik" <?= ($siswa['agama'] ?? '') == 'Katolik' ? 'selected' : '' ?>>Katolik</option>
                    <option value="Hindu" <?= ($siswa['agama'] ?? '') == 'Hindu' ? 'selected' : '' ?>>Hindu</option>
                    <option value="Buddha" <?= ($siswa['agama'] ?? '') == 'Buddha' ? 'selected' : '' ?>>Buddha</option>
                    <option value="Konghucu" <?= ($siswa['agama'] ?? '') == 'Konghucu' ? 'selected' : '' ?>>Konghucu</option>
                </select>
                <label for="dd_agama">Agama <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">menu_book</span>
            </div>

            <!-- Tempat Lahir -->
            <div class="fl-field">
                <input type="text" id="dd_tempat_lahir" name="tempat_lahir" value="<?= esc($siswa['tempat_lahir'] ?? '', 'attr') ?>" placeholder="contoh: Tanggamus">
                <label for="dd_tempat_lahir">Tempat Lahir <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">location_city</span>
            </div>

            <!-- Tanggal Lahir -->
            <div class="fl-field fl-field--no-icon fl-field--pw">
                <input type="text" name="tgl_lahir" id="tgl_lahir"
                       value="<?= (!empty($siswa['tgl_lahir']) && $siswa['tgl_lahir'] !== '0000-00-00') ? esc($siswa['tgl_lahir'], 'attr') : '' ?>"
                       placeholder="contoh: 2010-05-17" class="datepicker-siswa cursor-pointer">
                <label for="tgl_lahir">Tanggal Lahir <span class="text-red-500">*</span></label>
                <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-lg">calendar_month</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Section 2: Kontak & Komunikasi Siswa -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">contact_phone</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">2. Kontak &amp; Komunikasi</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- No. HP / WhatsApp Siswa -->
            <div class="fl-field">
                <input type="text" id="dd_no_hp_siswa" name="no_hp_siswa" value="<?= esc($siswa['no_hp_siswa'] ?? '', 'attr') ?>" class="font-mono" placeholder="contoh: 081234567890">
                <label for="dd_no_hp_siswa">No. HP / WhatsApp Siswa</label>
                <span class="material-symbols-outlined fl-icon">chat</span>
            </div>

            <!-- Email Siswa / Ortu -->
            <div class="fl-field">
                <input type="email" id="dd_email" name="email" value="<?= esc($siswa['email'] ?? '', 'attr') ?>" placeholder="contoh: nama@email.com">
                <label for="dd_email">Email Siswa / Orang Tua</label>
                <span class="material-symbols-outlined fl-icon">mail</span>
            </div>
        </div>
    </div>

    <!-- Section 3: Status Keluarga & Posisi Anak -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">group</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">3. Status Keluarga &amp; Posisi Anak</h4>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <!-- Status dalam Keluarga -->
            <div class="fl-field fl-field--no-icon">
                <select id="dd_status_keluarga" name="status_keluarga" class="cursor-pointer">
                    <option value="">-- Pilih Status --</option>
                    <option value="Anak Kandung" <?= ($siswa['status_keluarga'] ?? '') == 'Anak Kandung' ? 'selected' : '' ?>>Anak Kandung</option>
                    <option value="Anak Tiri" <?= ($siswa['status_keluarga'] ?? '') == 'Anak Tiri' ? 'selected' : '' ?>>Anak Tiri</option>
                    <option value="Anak Angkat" <?= ($siswa['status_keluarga'] ?? '') == 'Anak Angkat' ? 'selected' : '' ?>>Anak Angkat</option>
                </select>
                <label for="dd_status_keluarga">Status dalam Keluarga</label>
            </div>

            <!-- Anak Ke- -->
            <div class="fl-field fl-field--no-icon">
                <input type="number" id="dd_anak_ke" name="anak_ke" value="<?= esc($siswa['anak_ke'] ?? '', 'attr') ?>" min="1" placeholder="contoh: 1">
                <label for="dd_anak_ke">Anak Ke-</label>
            </div>

            <!-- Jumlah Saudara -->
            <div class="fl-field fl-field--no-icon">
                <input type="number" id="dd_jml_saudara" name="jml_saudara" value="<?= esc($siswa['jml_saudara'] ?? '', 'attr') ?>" min="0" placeholder="contoh: 2">
                <label for="dd_jml_saudara">Jumlah Saudara Kandung</label>
            </div>
        </div>
    </div>

    <!-- Section 4: Minat & Riwayat Prasekolah -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">stars</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">4. Minat &amp; Riwayat Prasekolah</h4>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- Hobi -->
            <div class="fl-field">
                <input type="text" id="dd_hobi" name="hobi" value="<?= esc($siswa['hobi'] ?? '', 'attr') ?>" placeholder="contoh: Membaca, Olahraga">
                <label for="dd_hobi">Hobi / Minat</label>
                <span class="material-symbols-outlined fl-icon">sports_soccer</span>
            </div>

            <!-- Cita-cita -->
            <div class="fl-field">
                <input type="text" id="dd_cita" name="cita" value="<?= esc($siswa['cita'] ?? '', 'attr') ?>" placeholder="contoh: Dokter, Guru">
                <label for="dd_cita">Cita-cita</label>
                <span class="material-symbols-outlined fl-icon">rocket_launch</span>
            </div>

            <!-- Pernah PAUD? -->
            <div class="fl-field fl-field--no-icon">
                <select id="dd_paud" name="paud" class="cursor-pointer">
                    <option value="">-- Pilih --</option>
                    <option value="Ya" <?= ($siswa['paud'] ?? '') == 'Ya' ? 'selected' : '' ?>>Ya, Pernah</option>
                    <option value="Tidak" <?= ($siswa['paud'] ?? '') == 'Tidak' ? 'selected' : '' ?>>Tidak</option>
                </select>
                <label for="dd_paud">Pernah PAUD?</label>
            </div>

            <!-- Pernah TK / RA? -->
            <div class="fl-field fl-field--no-icon">
                <select id="dd_tk" name="tk" class="cursor-pointer">
                    <option value="">-- Pilih --</option>
                    <option value="Ya" <?= ($siswa['tk'] ?? '') == 'Ya' ? 'selected' : '' ?>>Ya, Pernah</option>
                    <option value="Tidak" <?= ($siswa['tk'] ?? '') == 'Tidak' ? 'selected' : '' ?>>Tidak</option>
                </select>
                <label for="dd_tk">Pernah TK / RA?</label>
            </div>
        </div>
    </div>
</div>
