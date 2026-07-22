<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header">

            <a href="<?= site_url('nagari/create') ?>"

                class="btn btn-primary">

                Tambah Data

            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered" id="dataTable">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Kode</th>

                        <th>Nama Nagari</th>

                        <th>Kecamatan</th>

                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($nagari)) : ?>

                        <?php $no = 1; ?>

                        <?php foreach ($nagari as $n) : ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($n['kode_nagari']) ?></td>
                                <td><?= esc($n['nama_nagari']) ?></td>
                                <td><?= esc($n['kecamatan']) ?></td>

                                <td>

                                    <a href="<?= site_url('nagari/edit/' . $n['id_nagari']) ?>"
                                        class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i> Edit

                                    </a>

                                    <a href="<?= site_url('nagari/delete/' . $n['id_nagari']) ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="fas fa-trash"></i> Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data nagari.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?= $this->endSection() ?>