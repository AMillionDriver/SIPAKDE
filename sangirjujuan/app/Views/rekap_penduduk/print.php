<!DOCTYPE html>
<html lang="head">
<head>

<meta charset="UTF-8">
<title>Laporan Rekap Penduduk</title>

<style>

@page{
    size:F4 landscape;
    margin:10mm;
}

body{
    font-family:Arial,Helvetica,sans-serif;
    font-size:11px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #000;
    padding:3px;
    text-align:center;
}

th{
    font-weight:bold;
}

.text-left{
    text-align:left;
}

.no-border{
    border:none!important;
}

@media print{

.no-print{
display:none;
}

}

</style>

</head>

<body>

<div class="no-print" style="margin-bottom:15px">

<button onclick="window.print()">Print</button>

<a href="<?= site_url('rekap-penduduk') ?>">Kembali</a>

</div>

<table class="no-border">

<tr class="no-border">

<td class="no-border" width="80">

<!-- logo -->
<!-- <img src="<?= base_url('logo.png') ?>" width="70"> -->

</td>

<td class="no-border">

<h2 style="margin:0">PEMERINTAH KABUPATEN SOLOK SELATAN</h2>

<h2 style="margin:0">KECAMATAN SANGIR JUJUAN</h2>

<h3 style="margin:5px">LAPORAN PENDUDUK KECAMATAN SANGIR JUJUAN</h3>

</td>

</tr>

</table>

<br>

<table>

<thead>

<tr>

<th rowspan="3">No</th>

<th rowspan="3">Nagari</th>

<th colspan="4">Jumlah Penduduk Awal</th>

<th colspan="6">Penambahan</th>

<th colspan="6">Pengurangan</th>

<th colspan="4">Jumlah Penduduk Akhir Bulan Ini</th>

</tr>

<tr>

<th rowspan="2">KK</th>

<th colspan="3">Penduduk</th>

<th colspan="3">Lahir</th>

<th colspan="3">Datang</th>

<th colspan="3">Meninggal</th>

<th colspan="3">Pindah</th>

<th colspan="3">Penduduk</th>

<th rowspan="2">KK</th>

</tr>

<tr>

<th>LK</th>
<th>PR</th>
<th>JML</th>

<th>LK</th>
<th>PR</th>
<th>JML</th>

<th>LK</th>
<th>PR</th>
<th>JML</th>

<th>LK</th>
<th>PR</th>
<th>JML</th>

<th>LK</th>
<th>PR</th>
<th>JML</th>

<th>LK</th>
<th>PR</th>
<th>JML</th>

</tr>

<tr>

<?php for($i=1;$i<=22;$i++): ?>

<th><?= $i ?></th>

<?php endfor; ?>

</tr>

</thead>

<tbody>

<?php

$no=1;

$totalKK=0;
$totalLK=0;
$totalPR=0;
$totalJML=0;

$totalLahirLK=0;
$totalLahirPR=0;

$totalDatangLK=0;
$totalDatangPR=0;

$totalMeninggalLK=0;
$totalMeninggalPR=0;

$totalPindahLK=0;
$totalPindahPR=0;

$totalAkhirLK=0;
$totalAkhirPR=0;
$totalAkhir=0;

// Experimental Perubahan 1
$rekap = $rekap ?? [];

foreach($rekap as $r):

$lahir=$r['lahir_lk']+$r['lahir_pr'];
$datang=$r['datang_lk']+$r['datang_pr'];
$meninggal=$r['meninggal_lk']+$r['meninggal_pr'];
$pindah=$r['pindah_lk']+$r['pindah_pr'];

$akhirLK=
$r['jml_pdd_lk_awal']
+$r['lahir_lk']
+$r['datang_lk']
-$r['meninggal_lk']
-$r['pindah_lk'];

$akhirPR=
$r['jml_pdd_pr_awal']
+$r['lahir_pr']
+$r['datang_pr']
-$r['meninggal_pr']
-$r['pindah_pr'];

$akhir=$akhirLK+$akhirPR;

$totalKK+=$r['jml_kk_awal'];

$totalLK+=$r['jml_pdd_lk_awal'];
$totalPR+=$r['jml_pdd_pr_awal'];
$totalJML+=$r['jml_pdd_total_awal'];

$totalLahirLK+=$r['lahir_lk'];
$totalLahirPR+=$r['lahir_pr'];

$totalDatangLK+=$r['datang_lk'];
$totalDatangPR+=$r['datang_pr'];

$totalMeninggalLK+=$r['meninggal_lk'];
$totalMeninggalPR+=$r['meninggal_pr'];

$totalPindahLK+=$r['pindah_lk'];
$totalPindahPR+=$r['pindah_pr'];

$totalAkhirLK+=$akhirLK;
$totalAkhirPR+=$akhirPR;
$totalAkhir+=$akhir;

?>

<tr>

<td><?= $no++ ?></td>

<td class="text-left"><?= esc($r['nama_nagari']) ?></td>

<td><?= $r['jml_kk_awal'] ?></td>

<td><?= $r['jml_pdd_lk_awal'] ?></td>

<td><?= $r['jml_pdd_pr_awal'] ?></td>

<td><?= $r['jml_pdd_total_awal'] ?></td>

<td><?= $r['lahir_lk'] ?></td>

<td><?= $r['lahir_pr'] ?></td>

<td><?= $lahir ?></td>

<td><?= $r['datang_lk'] ?></td>

<td><?= $r['datang_pr'] ?></td>

<td><?= $datang ?></td>

<td><?= $r['meninggal_lk'] ?></td>

<td><?= $r['meninggal_pr'] ?></td>

<td><?= $meninggal ?></td>

<td><?= $r['pindah_lk'] ?></td>

<td><?= $r['pindah_pr'] ?></td>

<td><?= $pindah ?></td>

<td><?= $akhirLK ?></td>

<td><?= $akhirPR ?></td>

<td><?= $akhir ?></td>

<td><?= $r['jml_kk_awal'] ?></td>

</tr>

<?php endforeach; ?>

<tr style="font-weight:bold;background:#eee;">

<td colspan="2">Jumlah</td>

<td><?= number_format($totalKK) ?></td>

<td><?= number_format($totalLK) ?></td>

<td><?= number_format($totalPR) ?></td>

<td><?= number_format($totalJML) ?></td>

<td><?= number_format($totalLahirLK) ?></td>

<td><?= number_format($totalLahirPR) ?></td>

<td><?= number_format($totalLahirLK+$totalLahirPR) ?></td>

<td><?= number_format($totalDatangLK) ?></td>

<td><?= number_format($totalDatangPR) ?></td>

<td><?= number_format($totalDatangLK+$totalDatangPR) ?></td>

<td><?= number_format($totalMeninggalLK) ?></td>

<td><?= number_format($totalMeninggalPR) ?></td>

<td><?= number_format($totalMeninggalLK+$totalMeninggalPR) ?></td>

<td><?= number_format($totalPindahLK) ?></td>

<td><?= number_format($totalPindahPR) ?></td>

<td><?= number_format($totalPindahLK+$totalPindahPR) ?></td>

<td><?= number_format($totalAkhirLK) ?></td>

<td><?= number_format($totalAkhirPR) ?></td>

<td><?= number_format($totalAkhir) ?></td>

<td><?= number_format($totalKK) ?></td>

</tr>

</tbody>

</table>

<br><br>

<table class="no-border">

<tr class="no-border">

<td class="no-border" width="70%"></td>

<td class="no-border" align="center">

Lubuk Malako,
<?= date('d F Y') ?>
<br><b>CAMAT SANGIR JUJUAN</b></br>
<br><br><br><br>

<b>ELFI HENDRI, M.Pd</b>
<br>
<b>NIP.198202262006041006</b></br>
</td>

</tr>

</table>

<script>

window.onload=function(){

window.print();

}

</script>

</body>

</html>
