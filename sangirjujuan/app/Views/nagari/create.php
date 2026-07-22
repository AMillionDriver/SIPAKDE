<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <form action="<?= site_url('nagari/store') ?>" method="post">

        <div class="card shadow">

            <div class="card-body">

                <div class="form-group">

                    <label>Kode</label>

                    <input

                        type="text"

                        name="kode_nagari"

                        class="form-control"

                        required>

                </div>

                <div class="form-group">

                    <label>Nama Nagari</label>

                    <input

                        type="text"

                        name="nama_nagari"

                        class="form-control"

                        required>

                </div>

                <div class="form-group">

                    <label>Kecamatan</label>

                    <input

                        type="text"

                        name="kecamatan"

                        class="form-control"

                        required>

                </div>

                <button

                    class="btn btn-primary">

                    Simpan

                </button>

                <a

                    href="<?= site_url('nagari') ?>"

                    class="btn btn-secondary">

                    Kembali

                </a>

            </div>

        </div>

    </form>

</div>

<?= $this->endSection() ?>