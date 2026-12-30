<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title ?? 'Aplikasi Kemitraan') ?> | Kemitraan Sekolah</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark app-nav"><div class="container"><a class="navbar-brand fw-bold" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/dashboard">KEMITRAAN<span class="brand-dot">.</span></a>
<?php if(!empty($_SESSION['user'])): ?><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
<a class="nav-link" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/dashboard">Dashboard</a>
<?php if($_SESSION['user']['role']==='admin'): ?><a class="nav-link" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/students">Data Siswa</a><?php else: ?><a class="nav-link" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/survey">Isi Survei</a><?php endif; ?>
<span class="navbar-text text-white-50 small"><?= htmlspecialchars($_SESSION['user']['name']) ?></span><a class="btn btn-sm btn-outline-light ms-lg-2" href="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']),'/') ?>/logout">Keluar</a>
</div></div><?php endif; ?></div></nav><main class="container py-4">
