<?= $this->extend('layouts/verifikator_mobile') ?>

<?= $this->section('title') ?>Tulis Pesan Baru<?= $this->endSection() ?>

<?= $this->section('content') ?>
<header class="sticky top-0 z-30 bg-gradient-to-r from-[#4F46E5] via-[#5B5FEF] to-[#7C3AED] text-white px-4 py-3 shadow-md flex items-center gap-2.5">
    <a href="<?= base_url('verifikator/mobile/pesan') ?>" aria-label="Kembali ke Pesan"
       class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/15 border border-white/20 text-white active:scale-95 transition">
        <span class="material-symbols-outlined text-[20px]">arrow_back</span>
    </a>
    <div class="min-w-0">
        <h1 class="text-sm font-extrabold text-white truncate">Tulis Pesan Baru</h1>
        <p class="text-[11px] text-indigo-100">Kirim pesan langsung ke calon siswa</p>
    </div>
</header>

<div class="px-4 pt-4">
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 p-3.5 text-xs text-red-700 dark:border-red-900/50 dark:bg-red-950/40 dark:text-red-300">
            <ul class="list-disc list-inside space-y-0.5">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('verifikator/pesan/store') ?>" method="post" id="formMobilePesan" class="rounded-2xl bg-white p-4 border border-slate-100 shadow-xs dark:bg-gray-800 dark:border-gray-700/80 space-y-4">
        <?= csrf_field() ?>

        <!-- Searchable Penerima Dropdown -->
        <div class="relative">
            <select name="penerima_id" id="penerimaSelect" class="sr-only" tabindex="-1" aria-hidden="true">
                <option value="">-- Pilih Calon Siswa --</option>
                <?php foreach ($siswaList as $s): ?>
                    <option value="<?= $s['id_siswa'] ?>" <?= old('penerima_id') == $s['id_siswa'] ? 'selected' : '' ?>>
                        <?= esc($s['no_pendaftaran']) ?> - <?= esc($s['nama_lengkap']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <div class="fl-field fl-field--no-icon">
                <input type="text" id="searchPenerima" autocomplete="off"
                       placeholder="Ketik no. pendaftaran atau nama..."
                       role="combobox" aria-expanded="false" aria-controls="listboxPenerima" aria-autocomplete="list"
                       class="!pr-14">
                <label for="searchPenerima">Penerima (Calon Siswa) *</label>
                <button type="button" id="btnClearPenerima" aria-label="Hapus pilihan"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2 p-1 text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined text-base">close</span>
                </button>
            </div>

            <ul id="listboxPenerima" role="listbox"
                class="hidden absolute left-0 right-0 top-full z-30 mt-1 max-h-56 overflow-y-auto rounded-xl border border-slate-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-900"></ul>
        </div>

        <div class="fl-field fl-field--no-icon">
            <input type="text" name="subjek" id="subjek" value="<?= old('subjek') ?>" placeholder="contoh: Perbaikan Scan Berkas KK" required>
            <label for="subjek">Subjek Pesan *</label>
        </div>

        <div class="fl-field fl-field--no-icon">
            <textarea name="isi_pesan" id="isi_pesan" rows="5" placeholder="contoh: Mohon unggah ulang scan KK yang lebih jelas..." required><?= old('isi_pesan') ?></textarea>
            <label for="isi_pesan">Isi Pesan *</label>
        </div>

        <button type="submit" style="background-color:#5B5FEF;" class="w-full inline-flex items-center justify-center gap-1.5 rounded-xl py-3 px-4 text-xs font-bold text-white shadow-sm active:scale-95 transition cursor-pointer">
            <span class="material-symbols-outlined text-base">send</span>
            <span>Kirim Pesan</span>
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sel = document.getElementById('penerimaSelect');
    const inp = document.getElementById('searchPenerima');
    const box = document.getElementById('listboxPenerima');
    const clr = document.getElementById('btnClearPenerima');
    const opts = [...sel.options].filter(o => o.value !== '').map(o => ({ value: o.value, text: o.text.trim() }));

    if (sel.value) {
        const pre = opts.find(o => o.value === sel.value);
        if (pre) { inp.value = pre.text; clr.classList.remove('hidden'); }
    }

    function render(q = '') {
        const k = q.trim().toLowerCase();
        const matches = k ? opts.filter(o => o.text.toLowerCase().includes(k)) : opts;
        box.innerHTML = '';
        if (!matches.length) {
            box.innerHTML = '<li class="px-3.5 py-2.5 text-xs text-slate-400 italic">Siswa tidak ditemukan</li>';
        } else {
            matches.forEach(o => {
                const li = document.createElement('li');
                li.setAttribute('role', 'option');
                li.className = 'px-3.5 py-2 text-xs cursor-pointer text-slate-700 hover:bg-slate-100 dark:text-gray-200 dark:hover:bg-gray-800';
                li.textContent = o.text;
                li.addEventListener('mousedown', (e) => {
                    e.preventDefault();
                    sel.value = o.value;
                    inp.value = o.text;
                    clr.classList.remove('hidden');
                    box.classList.add('hidden');
                });
                box.appendChild(li);
            });
        }
        box.classList.remove('hidden');
    }

    inp.addEventListener('focus', () => render(sel.value ? '' : inp.value));
    inp.addEventListener('input', () => { sel.value = ''; clr.classList.toggle('hidden', !inp.value); render(inp.value); });
    inp.addEventListener('blur', () => setTimeout(() => box.classList.add('hidden'), 120));
    clr.addEventListener('click', () => { sel.value = ''; inp.value = ''; clr.classList.add('hidden'); inp.focus(); render(''); });

    document.getElementById('formMobilePesan').addEventListener('submit', function(e) {
        if (!sel.value) {
            e.preventDefault();
            inp.focus();
            alert('Pilih penerima pesan terlebih dahulu.');
        }
    });
});
</script>
<?= $this->endSection() ?>
