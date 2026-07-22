<?php
/** @var int $totalNagari */
/** @var int $totalKK */
/** @var int $totalPenduduk */
/** @var int $rekapBulanIni */
/** @var array $terbaru */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">
Dashboard
</h1>

<div class="row">

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-primary shadow h-100">

<div class="card-body">

<div class="text-xs font-weight-bold text-primary text-uppercase">

Total Nagari

</div>

<div class="h3">

<?= number_format($totalNagari) ?>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-success shadow h-100">

<div class="card-body">

<div class="text-xs font-weight-bold text-success">

Total KK

</div>

<div class="h3">

<?= number_format($totalKK) ?>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-info shadow h-100">

<div class="card-body">

<div class="text-xs font-weight-bold text-info">

Total Penduduk

</div>

<div class="h3">

<?= number_format($totalPenduduk) ?>

</div>

</div>

</div>

</div>

<div class="col-xl-3 col-md-6 mb-4">

<div class="card border-left-warning shadow h-100">

<div class="card-body">

<div class="text-xs font-weight-bold text-warning">

Rekap Bulan Ini

</div>

<div class="h3">

<?= number_format($rekapBulanIni) ?>

</div>

</div>

</div>

</div>

</div>

<div class="card shadow">

<div class="card-header">

Data Rekap Terbaru

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>No</th>

<th>Nagari</th>

<th>Bulan</th>

<th>KK</th>

<th>Total Penduduk</th>

</tr>

</thead>

<tbody>

<?php $no=1; foreach($terbaru as $r): ?>

<tr>

<td><?= $no++ ?></td>

<td><?= esc($r['nama_nagari']) ?></td>

<td><?= date('F Y', strtotime($r['bulan_tahun'])) ?></td>

<td><?= number_format($r['jml_kk_awal']) ?></td>

<td><?= number_format($r['jml_pdd_total_awal']) ?></td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>

<?= $this->endSection() ?>
