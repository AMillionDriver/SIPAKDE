<?php
/** @var array $rekap */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">

        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Rekap Penduduk
        </h1>

        <div>

            <a href="<?= site_url('rekap-penduduk/print') ?>"
                target="_blank"
                class="btn btn-success shadow-sm mr-2">

                <i class="fas fa-print"></i>
                Print Rekap

            </a>

            <a href="<?= site_url('rekap-penduduk/create') ?>"
                class="btn btn-primary shadow-sm">

                <i class="fas fa-plus"></i>
                Tambah Rekap

            </a>

        </div>

    </div>

    <?php if (session()->getFlashdata('success')) : ?>

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle"></i>

            <?= session()->getFlashdata('success') ?>

            <button type="button"
                class="close"
                data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <i class="fas fa-times-circle"></i>

            <?= session()->getFlashdata('error') ?>

            <button type="button"
                class="close"
                data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    <?php endif; ?>

    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">

                Data Rekap Penduduk

            </h6>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover"
                    id="dataTable"
                    width="100%">

                    <thead class="thead-light">

                        <tr class="text-center">

                            <th width="50">No</th>

                            <th>Nagari</th>

                            <th>Bulan</th>

                            <th>Jumlah KK</th>

                            <th>Laki-laki</th>

                            <th>Perempuan</th>

                            <th>Total</th>

                            <th width="120">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        ?>

                        <?php if (!empty($rekap)) : ?>

                            <?php foreach ($rekap as $r) : ?>

                                <tr>

                                    <td class="text-center">
                                        <?= $no++ ?>
                                    </td>

                                    <td>
                                        <?= esc($r['nama_nagari']) ?>
                                    </td>

                                    <td class="text-center">

                                        <?php
                                        if (
                                            !empty($r['bulan_tahun']) &&
                                            $r['bulan_tahun'] != '0000-00-00'
                                        ) {
                                            echo date('F Y', strtotime($r['bulan_tahun']));
                                        } else {
                                            echo '-';
                                        }
                                        ?>

                                    </td>

                                    <td class="text-center">
                                        <?= number_format($r['jml_kk_awal']) ?>
                                    </td>

                                    <td class="text-center text-primary">
                                        <?= number_format($r['jml_pdd_lk_awal']) ?>
                                    </td>

                                    <td class="text-center text-danger">
                                        <?= number_format($r['jml_pdd_pr_awal']) ?>
                                    </td>

                                    <td class="text-center font-weight-bold text-success">
                                        <?= number_format($r['jml_pdd_total_awal']) ?>
                                    </td>

                                    <td class="text-center">

                                        <a href="<?= site_url('rekap-penduduk/edit/' . $r['id_rekap']) ?>"
                                            class="btn btn-warning btn-sm"
                                            title="Edit">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                        <a href="<?= site_url('rekap-penduduk/delete/' . $r['id_rekap']) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus data?')"
                                            title="Hapus">

                                            <i class="fas fa-trash"></i>

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>

                                <td colspan="8" class="text-center">

                                    Tidak ada data.

                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>
