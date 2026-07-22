<?php
/** @var array $nagari */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Edit Data Nagari
            </h6>
        </div>

        <div class="card-body">

            <form action="<?= site_url('nagari/update/' . $nagari['id_nagari']) ?>" method="post">

                <?= csrf_field() ?>

                <div class="form-group">
                    <label>Kode Nagari</label>
                    <input type="text"
                        name="kode_nagari"
                        class="form-control"
                        value="<?= esc($nagari['kode_nagari']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Nama Nagari</label>
                    <input type="text"
                        name="nama_nagari"
                        class="form-control"
                        value="<?= esc($nagari['nama_nagari']) ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Kecamatan</label>
                    <input type="text"
                        name="kecamatan"
                        class="form-control"
                        value="<?= esc($nagari['kecamatan']) ?>"
                        required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>

                <a href="<?= site_url('nagari') ?>" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<?= $this->endSection() ?>