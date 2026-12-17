<!-- Tab: Orang Tua -->
<div id="content-orangTua" class="tab-content hidden space-y-6">
    <!-- Header -->
    <div class="pb-2 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                <span class="material-symbols-outlined text-lg">family_restroom</span>
            </span>
            <span>Data Orang Tua &amp; Wali Siswa</span>
        </h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Lengkapi data ayah kandung, ibu kandung, dan wali (jika siswa diasuh oleh wali).</p>
    </div>

    <!-- Data Ayah Kandung Card -->
    <div class="rounded-2xl border border-blue-100 bg-white p-5 sm:p-6 shadow-sm dark:border-blue-950/50 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-blue-50 dark:border-gray-800">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-500 text-white shadow-sm shadow-blue-500/20">
                    <span class="material-symbols-outlined text-lg">person</span>
                </span>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-gray-900 dark:text-white">Data Ayah Kandung</h4>
                    <p class="text-[11px] text-gray-400">Identitas ayah sesuai dokumen kependudukan</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                Ayah
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- Nama Lengkap Ayah -->
            <div class="md:col-span-2 fl-field">
                <input type="text" id="ot_nama_ayah" name="nama_ayah" value="<?= esc($siswa['nama_ayah'] ?? '', 'attr') ?>" placeholder="contoh: Hendra Wijaya">
                <label for="ot_nama_ayah">Nama Lengkap Ayah <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">person</span>
            </div>

            <!-- Status Keberadaan Ayah -->
            <div class="fl-field">
                <select id="ot_status_ayah" name="status_ayah" class="cursor-pointer">
                    <option value="">-- Pilih Status --</option>
                    <option value="Masih Hidup" <?= ($siswa['status_ayah'] ?? '') == 'Masih Hidup' ? 'selected' : '' ?>>Masih Hidup</option>
                    <option value="Telah Meninggal" <?= ($siswa['status_ayah'] ?? '') == 'Telah Meninggal' ? 'selected' : '' ?>>Telah Meninggal</option>
                    <option value="Tidak Diketahui" <?= ($siswa['status_ayah'] ?? '') == 'Tidak Diketahui' ? 'selected' : '' ?>>Tidak Diketahui</option>
                </select>
                <label for="ot_status_ayah">Status Keberadaan Ayah</label>
                <span class="material-symbols-outlined fl-icon">vital_signs</span>
            </div>

            <!-- NIK Ayah -->
            <div class="fl-field">
                <input type="text" id="ot_nik_ayah" name="nik_ayah" value="<?= esc($siswa['nik_ayah'] ?? '', 'attr') ?>" maxlength="16" class="font-mono" placeholder="contoh: 1806010101800001">
                <label for="ot_nik_ayah">NIK Ayah</label>
                <span class="material-symbols-outlined fl-icon">credit_card</span>
            </div>

            <!-- Tempat Lahir Ayah -->
            <div class="fl-field">
                <input type="text" id="ot_tempat_lahir_ayah" name="tempat_lahir_ayah" value="<?= esc($siswa['tempat_lahir_ayah'] ?? '', 'attr') ?>" placeholder="contoh: Tanggamus">
                <label for="ot_tempat_lahir_ayah">Tempat Lahir Ayah</label>
                <span class="material-symbols-outlined fl-icon">location_city</span>
            </div>

            <!-- Tanggal Lahir Ayah -->
            <div class="fl-field fl-field--no-icon fl-field--pw">
                <input type="text" name="tgl_lahir_ayah" id="tgl_lahir_ayah"
                       value="<?= (!empty($siswa['tgl_lahir_ayah']) && $siswa['tgl_lahir_ayah'] !== '0000-00-00') ? esc($siswa['tgl_lahir_ayah'], 'attr') : '' ?>"
                       placeholder="contoh: 1980-05-12" class="datepicker-parent">
                <label for="tgl_lahir_ayah">Tanggal Lahir Ayah</label>
                <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-lg">calendar_month</span>
                </span>
            </div>

            <!-- Pendidikan Terakhir Ayah -->
            <div class="fl-field">
                <select id="ot_pdd_ayah" name="pdd_ayah" class="cursor-pointer">
                    <option value="">-- Pilih Pendidikan --</option>
                    <?php foreach (['Tidak Sekolah', 'SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / Sederajat', 'D1 / D2 / D3', 'D4 / S1', 'S2', 'S3'] as $pdd): ?>
                        <option value="<?= $pdd ?>" <?= ($siswa['pdd_ayah'] ?? '') == $pdd ? 'selected' : '' ?>><?= $pdd ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="ot_pdd_ayah">Pendidikan Terakhir Ayah</label>
                <span class="material-symbols-outlined fl-icon">school</span>
            </div>

            <!-- Pekerjaan Ayah -->
            <div class="fl-field">
                <select id="ot_pekerjaan_ayah" name="pekerjaan_ayah" class="cursor-pointer">
                    <option value="">-- Pilih Pekerjaan --</option>
                    <?php if(!empty($pekerjaan)): foreach ($pekerjaan as $pk): ?>
                        <option value="<?= esc($pk['nama_pekerjaan']) ?>" <?= ($siswa['pekerjaan_ayah'] ?? '') == $pk['nama_pekerjaan'] ? 'selected' : '' ?>>
                            <?= esc($pk['nama_pekerjaan']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <label for="ot_pekerjaan_ayah">Pekerjaan Ayah</label>
                <span class="material-symbols-outlined fl-icon">work</span>
            </div>

            <!-- Penghasilan Bulanan Ayah -->
            <div class="md:col-span-2 fl-field">
                <select id="ot_penghasilan_ayah" name="penghasilan_ayah" class="cursor-pointer">
                    <option value="">-- Pilih Rentang Penghasilan --</option>
                    <?php if(!empty($penghasilan)): foreach ($penghasilan as $p): ?>
                        <option value="<?= esc($p['nama_penghasilan']) ?>" <?= ($siswa['penghasilan_ayah'] ?? '') == $p['nama_penghasilan'] ? 'selected' : '' ?>>
                            <?= esc($p['nama_penghasilan']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <label for="ot_penghasilan_ayah">Penghasilan Bulanan Ayah</label>
                <span class="material-symbols-outlined fl-icon">payments</span>
            </div>
        </div>
    </div>

    <!-- Data Ibu Kandung Card -->
    <div class="rounded-2xl border border-rose-100 bg-white p-5 sm:p-6 shadow-sm dark:border-rose-950/50 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center justify-between pb-3 border-b border-rose-50 dark:border-gray-800">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-rose-500 text-white shadow-sm shadow-rose-500/20">
                    <span class="material-symbols-outlined text-lg">person_3</span>
                </span>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-gray-900 dark:text-white">Data Ibu Kandung</h4>
                    <p class="text-[11px] text-gray-400">Identitas ibu sesuai dokumen kependudukan</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">
                Ibu
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- Nama Lengkap Ibu -->
            <div class="md:col-span-2 fl-field">
                <input type="text" id="ot_nama_ibu" name="nama_ibu" value="<?= esc($siswa['nama_ibu'] ?? '', 'attr') ?>" placeholder="contoh: Siti Aminah">
                <label for="ot_nama_ibu">Nama Lengkap Ibu <span class="text-red-500">*</span></label>
                <span class="material-symbols-outlined fl-icon">person_3</span>
            </div>

            <!-- Status Keberadaan Ibu -->
            <div class="fl-field">
                <select id="ot_status_ibu" name="status_ibu" class="cursor-pointer">
                    <option value="">-- Pilih Status --</option>
                    <option value="Masih Hidup" <?= ($siswa['status_ibu'] ?? '') == 'Masih Hidup' ? 'selected' : '' ?>>Masih Hidup</option>
                    <option value="Telah Meninggal" <?= ($siswa['status_ibu'] ?? '') == 'Telah Meninggal' ? 'selected' : '' ?>>Telah Meninggal</option>
                    <option value="Tidak Diketahui" <?= ($siswa['status_ibu'] ?? '') == 'Tidak Diketahui' ? 'selected' : '' ?>>Tidak Diketahui</option>
                </select>
                <label for="ot_status_ibu">Status Keberadaan Ibu</label>
                <span class="material-symbols-outlined fl-icon">vital_signs</span>
            </div>

            <!-- NIK Ibu -->
            <div class="fl-field">
                <input type="text" id="ot_nik_ibu" name="nik_ibu" value="<?= esc($siswa['nik_ibu'] ?? '', 'attr') ?>" maxlength="16" class="font-mono" placeholder="contoh: 1806010101820002">
                <label for="ot_nik_ibu">NIK Ibu</label>
                <span class="material-symbols-outlined fl-icon">credit_card</span>
            </div>

            <!-- Tempat Lahir Ibu -->
            <div class="fl-field">
                <input type="text" id="ot_tempat_lahir_ibu" name="tempat_lahir_ibu" value="<?= esc($siswa['tempat_lahir_ibu'] ?? '', 'attr') ?>" placeholder="contoh: Tanggamus">
                <label for="ot_tempat_lahir_ibu">Tempat Lahir Ibu</label>
                <span class="material-symbols-outlined fl-icon">location_city</span>
            </div>

            <!-- Tanggal Lahir Ibu -->
            <div class="fl-field fl-field--no-icon fl-field--pw">
                <input type="text" name="tgl_lahir_ibu" id="tgl_lahir_ibu"
                       value="<?= (!empty($siswa['tgl_lahir_ibu']) && $siswa['tgl_lahir_ibu'] !== '0000-00-00') ? esc($siswa['tgl_lahir_ibu'], 'attr') : '' ?>"
                       placeholder="contoh: 1982-08-20" class="datepicker-parent">
                <label for="tgl_lahir_ibu">Tanggal Lahir Ibu</label>
                <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-lg">calendar_month</span>
                </span>
            </div>

            <!-- Pendidikan Terakhir Ibu -->
            <div class="fl-field">
                <select id="ot_pdd_ibu" name="pdd_ibu" class="cursor-pointer">
                    <option value="">-- Pilih Pendidikan --</option>
                    <?php foreach (['Tidak Sekolah', 'SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / Sederajat', 'D1 / D2 / D3', 'D4 / S1', 'S2', 'S3'] as $pdd): ?>
                        <option value="<?= $pdd ?>" <?= ($siswa['pdd_ibu'] ?? '') == $pdd ? 'selected' : '' ?>><?= $pdd ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="ot_pdd_ibu">Pendidikan Terakhir Ibu</label>
                <span class="material-symbols-outlined fl-icon">school</span>
            </div>

            <!-- Pekerjaan Ibu -->
            <div class="fl-field">
                <select id="ot_pekerjaan_ibu" name="pekerjaan_ibu" class="cursor-pointer">
                    <option value="">-- Pilih Pekerjaan --</option>
                    <?php if(!empty($pekerjaan)): foreach ($pekerjaan as $pk): ?>
                        <option value="<?= esc($pk['nama_pekerjaan']) ?>" <?= ($siswa['pekerjaan_ibu'] ?? '') == $pk['nama_pekerjaan'] ? 'selected' : '' ?>>
                            <?= esc($pk['nama_pekerjaan']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <label for="ot_pekerjaan_ibu">Pekerjaan Ibu</label>
                <span class="material-symbols-outlined fl-icon">work</span>
            </div>

            <!-- Penghasilan Bulanan Ibu -->
            <div class="fl-field">
                <select id="ot_penghasilan_ibu" name="penghasilan_ibu" class="cursor-pointer">
                    <option value="">-- Pilih Rentang Penghasilan --</option>
                    <?php if(!empty($penghasilan)): foreach ($penghasilan as $p): ?>
                        <option value="<?= esc($p['nama_penghasilan']) ?>" <?= ($siswa['penghasilan_ibu'] ?? '') == $p['nama_penghasilan'] ? 'selected' : '' ?>>
                            <?= esc($p['nama_penghasilan']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <label for="ot_penghasilan_ibu">Penghasilan Bulanan Ibu</label>
                <span class="material-symbols-outlined fl-icon">payments</span>
            </div>

            <!-- No. HP / WhatsApp Orang Tua (PROMINENT) -->
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5 dark:border-emerald-900/50 dark:bg-emerald-950/20">
                <div class="fl-field">
                    <input type="text" id="ot_no_hp_ortu" name="no_hp_ortu" value="<?= esc($siswa['no_hp_ortu'] ?? '', 'attr') ?>" class="font-mono font-bold" placeholder="contoh: 081234567890">
                    <label for="ot_no_hp_ortu">No. HP Ortu / Narahubung <span class="text-red-500">*</span></label>
                    <span class="material-symbols-outlined fl-icon text-emerald-600">call</span>
                </div>
                <span class="text-[10px] text-gray-500 dark:text-gray-400 mt-1.5 block">Wajib aktif WhatsApp untuk konfirmasi kelulusan &amp; pembiayaan.</span>
            </div>
        </div>
    </div>

    <!-- Data Wali Siswa Card (Opsional) -->
    <div class="rounded-2xl border border-amber-100 bg-white p-5 sm:p-6 shadow-sm dark:border-amber-950/50 dark:bg-gray-800/40 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-amber-50 dark:border-gray-800">
            <div class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-500 text-white shadow-sm shadow-amber-500/20">
                    <span class="material-symbols-outlined text-lg">supervised_user_circle</span>
                </span>
                <div>
                    <h4 class="text-xs sm:text-sm font-bold uppercase tracking-wider text-gray-900 dark:text-white">Data Wali Siswa <span class="text-xs font-normal text-gray-400 lowercase">(opsional)</span></h4>
                    <p class="text-[11px] text-gray-400">Diisi jika calon siswa tinggal/diasuh bersama wali</p>
                </div>
            </div>

            <!-- Wali Quick Switcher -->
            <div class="flex items-center gap-2">
                <label for="pilih_wali" class="text-xs font-semibold text-gray-600 dark:text-gray-400 shrink-0">Opsi Cepat:</label>
                <select id="pilih_wali" onchange="handleWaliChanged()" class="form-input-control border border-gray-300 dark:border-gray-600 text-xs font-bold py-1.5 px-3 bg-gray-50 dark:bg-gray-800 cursor-pointer">
                    <option value="lainnya">Lainnya / Isi Manual</option>
                    <option value="ayah">Sama dengan Data Ayah</option>
                    <option value="ibu">Sama dengan Data Ibu</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
            <!-- Nama Lengkap Wali -->
            <div class="md:col-span-2 fl-field">
                <input type="text" id="nama_wali" name="nama_wali" value="<?= esc($siswa['nama_wali'] ?? '', 'attr') ?>" class="wali-field" placeholder="contoh: Ahmad Sudirman">
                <label for="nama_wali">Nama Lengkap Wali</label>
                <span class="material-symbols-outlined fl-icon">person</span>
            </div>

            <!-- NIK Wali -->
            <div class="fl-field">
                <input type="text" id="nik_wali" name="nik_wali" value="<?= esc($siswa['nik_wali'] ?? '', 'attr') ?>" maxlength="16" class="font-mono wali-field" placeholder="contoh: 1806010101780003">
                <label for="nik_wali">NIK Wali</label>
                <span class="material-symbols-outlined fl-icon">credit_card</span>
            </div>

            <!-- Tempat Lahir Wali -->
            <div class="fl-field">
                <input type="text" id="tempat_lahir_wali" name="tempat_lahir_wali" value="<?= esc($siswa['tempat_lahir_wali'] ?? '', 'attr') ?>" class="wali-field" placeholder="contoh: Tanggamus">
                <label for="tempat_lahir_wali">Tempat Lahir Wali</label>
                <span class="material-symbols-outlined fl-icon">location_city</span>
            </div>

            <!-- Tanggal Lahir Wali -->
            <div class="fl-field fl-field--no-icon fl-field--pw">
                <input type="text" id="tgl_lahir_wali" name="tgl_lahir_wali"
                       value="<?= (!empty($siswa['tgl_lahir_wali']) && $siswa['tgl_lahir_wali'] !== '0000-00-00') ? esc($siswa['tgl_lahir_wali'], 'attr') : '' ?>"
                       placeholder="contoh: 1978-03-15" class="datepicker-parent wali-field">
                <label for="tgl_lahir_wali">Tanggal Lahir Wali</label>
                <span class="pointer-events-none absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 dark:text-gray-500">
                    <span class="material-symbols-outlined text-lg">calendar_month</span>
                </span>
            </div>

            <!-- Pendidikan Terakhir Wali -->
            <div class="fl-field">
                <input type="text" id="pdd_wali" name="pdd_wali" value="<?= esc($siswa['pdd_wali'] ?? '', 'attr') ?>" class="wali-field" placeholder="contoh: S1 / SMA">
                <label for="pdd_wali">Pendidikan Terakhir Wali</label>
                <span class="material-symbols-outlined fl-icon">school</span>
            </div>

            <!-- Pekerjaan Wali -->
            <div class="fl-field">
                <input type="text" id="pekerjaan_wali" name="pekerjaan_wali" value="<?= esc($siswa['pekerjaan_wali'] ?? '', 'attr') ?>" class="wali-field" placeholder="contoh: Wiraswasta">
                <label for="pekerjaan_wali">Pekerjaan Wali</label>
                <span class="material-symbols-outlined fl-icon">work</span>
            </div>

            <!-- Penghasilan Bulanan Wali -->
            <div class="md:col-span-2 fl-field">
                <select id="penghasilan_wali" name="penghasilan_wali" class="cursor-pointer wali-field">
                    <option value="">-- Pilih Rentang Penghasilan Wali --</option>
                    <?php if(!empty($penghasilan)): foreach ($penghasilan as $p): ?>
                        <option value="<?= esc($p['nama_penghasilan']) ?>" <?= ($siswa['penghasilan_wali'] ?? '') == $p['nama_penghasilan'] ? 'selected' : '' ?>>
                            <?= esc($p['nama_penghasilan']) ?>
                        </option>
                    <?php endforeach; endif; ?>
                </select>
                <label for="penghasilan_wali">Penghasilan Bulanan Wali</label>
                <span class="material-symbols-outlined fl-icon">payments</span>
            </div>
        </div>
    </div>
</div>
