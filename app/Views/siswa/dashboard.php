<?= $this->extend('layouts/siswa') ?>

<?= $this->section('title') ?>Dashboard Siswa<?= $this->endSection() ?>
<?= $this->section('page_title') ?>
<span class="material-symbols-outlined text-brand-500 mr-1">dashboard</span> Dashboard Siswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?= view('siswa/_dashboard_core', get_defined_vars()) ?>
<?= $this->endSection() ?>
