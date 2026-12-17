<!-- Tab: Alamat -->
<div id="content-alamat" class="tab-content hidden space-y-6">
    <!-- Header -->
    <div class="pb-2 border-b border-gray-100 dark:border-gray-800">
        <h3 class="text-base font-bold text-gray-900 dark:text-white flex items-center gap-2">
            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                <span class="material-symbols-outlined text-lg">home_pin</span>
            </span>
            <span>Alamat Domisili &amp; Tempat Tinggal</span>
        </h3>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Pilih provinsi hingga desa/kelurahan sesuai alamat tempat tinggal calon siswa saat ini.</p>
    </div>

    <!-- Section 1: Alamat Domisili & Wilayah Administratif -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">map</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">1. Alamat Jalan &amp; Wilayah Administratif</h4>
        </div>

        <div class="space-y-4">
            <!-- Alamat Jalan / RT / RW -->
            <div class="fl-field">
                <textarea id="al_alamat_siswa" name="alamat_siswa" rows="2" placeholder="contoh: Jl. Merdeka No. 45, RT 02 / RW 05"><?= esc($siswa['alamat_siswa'] ?? '') ?></textarea>
                <label for="al_alamat_siswa">Alamat Jalan / RT / RW / Dusun <span class="text-red-500">*</span></label>
            </div>

            <!-- Cascading Region Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Provinsi -->
                <div class="fl-field fl-field--no-icon">
                    <select id="provinsi" name="prov" class="cursor-pointer">
                        <option value="">-- Memuat Provinsi --</option>
                    </select>
                    <label for="provinsi">Provinsi <span class="text-red-500">*</span></label>
                    <input type="hidden" id="provinsi_id" value="">
                </div>

                <!-- Kabupaten / Kota -->
                <div class="fl-field fl-field--no-icon">
                    <select id="kabupaten" name="kab" class="cursor-pointer" disabled>
                        <option value="">-- Pilih Provinsi Dahulu --</option>
                    </select>
                    <label for="kabupaten">Kabupaten / Kota <span class="text-red-500">*</span></label>
                    <input type="hidden" id="kabupaten_id" value="">
                </div>

                <!-- Kecamatan -->
                <div class="fl-field fl-field--no-icon">
                    <select id="kecamatan" name="kec" class="cursor-pointer" disabled>
                        <option value="">-- Pilih Kab/Kota Dahulu --</option>
                    </select>
                    <label for="kecamatan">Kecamatan <span class="text-red-500">*</span></label>
                    <input type="hidden" id="kecamatan_id" value="">
                </div>

                <!-- Desa / Kelurahan -->
                <div class="fl-field fl-field--no-icon">
                    <select id="kelurahan" name="desa" class="cursor-pointer" disabled>
                        <option value="">-- Pilih Kecamatan Dahulu --</option>
                    </select>
                    <label for="kelurahan">Desa / Kelurahan <span class="text-red-500">*</span></label>
                </div>

                <!-- Kode Pos -->
                <div class="fl-field">
                    <input type="text" id="al_kode_pos" name="kode_pos" value="<?= esc($siswa['kode_pos'] ?? '', 'attr') ?>" class="font-mono" placeholder="contoh: 35379">
                    <label for="al_kode_pos">Kode Pos</label>
                    <span class="material-symbols-outlined fl-icon">markunread_mailbox</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 2: Aksesibilitas & Karakteristik Tempat Tinggal -->
    <div class="rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-sm dark:border-gray-800 dark:bg-gray-800/40 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-gray-100 dark:border-gray-800">
            <span class="material-symbols-outlined text-brand-500 text-lg">commute</span>
            <h4 class="text-xs font-bold uppercase tracking-wider text-gray-800 dark:text-gray-200">2. Karakteristik Tinggal &amp; Aksesibilitas</h4>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5">
            <!-- Jenis Tinggal -->
            <div class="fl-field">
                <select id="al_jenis_tinggal" name="jenis_tinggal" class="cursor-pointer">
                    <option value="">-- Pilih Jenis Tinggal --</option>
                    <option value="Bersama Orang Tua" <?= ($siswa['jenis_tinggal'] ?? '') == 'Bersama Orang Tua' ? 'selected' : '' ?>>Bersama Orang Tua</option>
                    <option value="Bersama Wali" <?= ($siswa['jenis_tinggal'] ?? '') == 'Bersama Wali' ? 'selected' : '' ?>>Bersama Wali</option>
                    <option value="Kost" <?= ($siswa['jenis_tinggal'] ?? '') == 'Kost' ? 'selected' : '' ?>>Kost</option>
                    <option value="Asrama" <?= ($siswa['jenis_tinggal'] ?? '') == 'Asrama' ? 'selected' : '' ?>>Asrama / Pesantren</option>
                    <option value="Panti Asuhan" <?= ($siswa['jenis_tinggal'] ?? '') == 'Panti Asuhan' ? 'selected' : '' ?>>Panti Asuhan</option>
                </select>
                <label for="al_jenis_tinggal">Jenis Tempat Tinggal</label>
                <span class="material-symbols-outlined fl-icon">apartment</span>
            </div>

            <!-- Jarak Rumah ke Sekolah -->
            <div class="fl-field">
                <input type="number" id="al_jarak" name="jarak" value="<?= esc($siswa['jarak'] ?? '', 'attr') ?>" step="0.1" min="0" placeholder="contoh: 2.5">
                <label for="al_jarak">Jarak ke Sekolah (km)</label>
                <span class="material-symbols-outlined fl-icon">straighten</span>
            </div>

            <!-- Moda Transportasi -->
            <div class="fl-field">
                <select id="al_trans" name="trans" class="cursor-pointer">
                    <option value="">-- Pilih Transportasi --</option>
                    <option value="Jalan Kaki" <?= ($siswa['trans'] ?? '') == 'Jalan Kaki' ? 'selected' : '' ?>>Jalan Kaki</option>
                    <option value="Sepeda" <?= ($siswa['trans'] ?? '') == 'Sepeda' ? 'selected' : '' ?>>Sepeda</option>
                    <option value="Motor" <?= ($siswa['trans'] ?? '') == 'Motor' ? 'selected' : '' ?>>Sepeda Motor</option>
                    <option value="Mobil" <?= ($siswa['trans'] ?? '') == 'Mobil' ? 'selected' : '' ?>>Mobil Pribadi</option>
                    <option value="Angkutan Umum" <?= ($siswa['trans'] ?? '') == 'Angkutan Umum' ? 'selected' : '' ?>>Angkutan Umum</option>
                    <option value="Lainnya" <?= ($siswa['trans'] ?? '') == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                </select>
                <label for="al_trans">Moda Transportasi Utama</label>
                <span class="material-symbols-outlined fl-icon">directions_bike</span>
            </div>
        </div>
    </div>
</div>
