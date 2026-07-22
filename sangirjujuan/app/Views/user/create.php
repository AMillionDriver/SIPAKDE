<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Judul -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">
            <i class="fas fa-users text-primary"></i>
            Tambah User Baru
        </h1>

        <a href="<?= site_url('user') ?>" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if(session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('user/store') ?>" method="post">

        <?= csrf_field() ?>

        <!-- ================= DATA INPUT ================= -->
        <div class="card shadow mb-4">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-primary">

                    <i class="fas fa-clipboard-list"></i>
                    Data Input

                </h6>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Nagari</label>

                            <select
                                name="id_nagari"
                                class="form-control"
                                required>

                                <option value="">-- Pilih Nagari --</option>

                                <?php $nagari = $nagari ?? [];
                                foreach($nagari as $n): ?>

                                    <option value="<?= $n['id_nagari'] ?>">

                                        <?= esc($n['nama_nagari']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Bulan / Tahun</label>

                            <input
                                type="month"
                                name="bulan_tahun"
                                class="form-control"
                                required>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- ================= DATA AWAL ================= -->

        <div class="card shadow mb-4">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-success">

                    <i class="fas fa-chart-bar"></i>

                    Data Awal

                </h6>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Jumlah KK</label>

                            <input
                                type="number"
                                name="jml_kk_awal"
                                class="form-control"
                                value="0"
                                min="0">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Laki-laki</label>

                            <input
                                type="number"
                                id="lk"
                                name="jml_pdd_lk_awal"
                                class="form-control"
                                value="0"
                                min="0">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Perempuan</label>

                            <input
                                type="number"
                                id="pr"
                                name="jml_pdd_pr_awal"
                                class="form-control"
                                value="0"
                                min="0">

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>Total Penduduk</label>

                            <input
                                type="number"
                                id="total"
                                name="jml_pdd_total_awal"
                                class="form-control bg-light font-weight-bold"
                                readonly>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- ================= MUTASI ================= -->

        <div class="card shadow mb-4">

            <div class="card-header py-3">

                <h6 class="m-0 font-weight-bold text-info">

                    <i class="fas fa-exchange-alt"></i>

                    Mutasi Penduduk

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <thead class="thead-light">

                        <tr class="text-center">

                            <th>Jenis Mutasi</th>

                            <th>Laki-laki</th>

                            <th>Perempuan</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php

                    $mutasi = [

                        'lahir'     => 'Lahir',

                        'datang'    => 'Datang',

                        'meninggal' => 'Meninggal',

                        'pindah'    => 'Pindah'

                    ];

                    foreach($mutasi as $key=>$label):

                    ?>

                    <tr>

                        <td><?= $label ?></td>

                        <td>

                            <input
                                type="number"
                                class="form-control"
                                name="<?= $key ?>_lk"
                                value="0"
                                min="0">

                        </td>

                        <td>

                            <input
                                type="number"
                                class="form-control"
                                name="<?= $key ?>_pr"
                                value="0"
                                min="0">

                        </td>

                    </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

        <button class="btn btn-primary shadow-sm">

            <i class="fas fa-save"></i>

            Simpan

        </button>

        <button type="reset" class="btn btn-secondary">

            <i class="fas fa-sync"></i>

            Reset

        </button>

    </form>

</div>

<script>

function hitungTotal(){

    let lk = parseInt(document.getElementById('lk').value) || 0;

    let pr = parseInt(document.getElementById('pr').value) || 0;

    document.getElementById('total').value = lk + pr;

}

document.getElementById('lk').addEventListener('input', hitungTotal);

document.getElementById('pr').addEventListener('input', hitungTotal);

hitungTotal();

</script>

<?= $this->endSection() ?>
