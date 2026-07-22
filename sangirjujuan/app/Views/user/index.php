<?php
/** @var array $user */
?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

    <div class="card shadow mb-4">

        <div class="card-header py-3">

            <h6 class="m-0 font-weight-bold text-primary">

                Data User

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

                            <th>Nama Lengkap</th>

                            <th>Username</th>

                            <th>Password</th>

                            <th>Role</th>

                            <th>Status</th>

                            <th>Login Terakhir</th>

                            <th>Di Buat Pada</th>
                            
                            <th>Di Perbaharui Pada</th>

                            <th width="120">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        ?>

                        <?php if (!empty($user)) : ?>

                            <?php foreach ($user as $us) : ?>

                                <tr>

                                    <td class="text-center">
                                        <?= $no++ ?>
                                    </td>

                                    <td>
                                        <?= esc($us['id_nagari']) ?>
                                    </td>

                                    <td>
                                        <?= esc($us['nama_lengkap']) ?>
                                    </td>

                                    <td>
                                        <?= esc($us['username']) ?>
                                    </td>

                                    <td>
                                        <?= esc($us['password']) ?>
                                    </td>

                                    <td>
                                        <?= esc($us['role']) ?>
                                    </td>

                                    <td>
                                        <?= esc($us['status']) ?>
                                    </td>

                                    <td class="text-center">

                                        <?php
                                        if (
                                            !empty($us['login_terakhir']) &&
                                            $us['login_terakhir'] != '0000-00-00 00:00:00'
                                        ) {
                                            echo date('d-m-Y H:i:s', strtotime($r['login_terakhir']));
                                        } else {
                                            echo '-';
                                        }
                                        ?>

                                    </td>

                                    <td class="text-center">

                                        <a href="<?= site_url('user/edit/' . $us['id_rekap']) ?>"
                                            class="btn btn-warning btn-sm"
                                            title="Edit">

                                            <i class="fas fa-edit"></i>

                                        </a>

                                        <a href="<?= site_url('user/delete/' . $us['id_rekap']) ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus user ini?')"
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
