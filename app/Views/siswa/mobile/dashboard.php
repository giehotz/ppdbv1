<?= $this->extend('layouts/siswa_mobile') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Dashboard Siswa<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="pb-6">
    <?= view('siswa/_dashboard_core', get_defined_vars()) ?>
</div>
<?= $this->endSection() ?>
