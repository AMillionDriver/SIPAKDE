<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= isset($title) ? esc($title) : 'Sistem Kependudukan' ?></title>

    <!-- Bootstrap -->
    <link href="<?= base_url('sb-admin-2/vendor/bootstrap/scss/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="<?= base_url('sb-admin-2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">

    <!-- SB Admin 2 -->
    <link href="<?= base_url('sb-admin-2/css/sb-admin-2.min.css') ?>" rel="stylesheet">

    <!-- DataTables -->
    <link href="<?= base_url('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">

</head>

<body id="page-top">

<div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= site_url() ?>">

            <div class="sidebar-brand-icon">
                <i class="fas fa-city"></i>
            </div>

            <div class="sidebar-brand-text mx-3">
                SIPAKDE
            </div>

        </a>

        <hr class="sidebar-divider">

        <li class="nav-item">
            <a class="nav-link" href="<?= site_url() ?>">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('nagari') ?>">
                <i class="fas fa-map-marker-alt"></i>
                <span>Data Nagari</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= site_url('rekap-penduduk') ?>">
                <i class="fas fa-users"></i>
                <span>Rekap Penduduk</span>
            </a>
        </li>
                <li class="nav-item">
            <a class="nav-link" href="<?= site_url('User') ?>">
                <i class="fas fa-users"></i>
                <span>Data User</span>
            </a>


    </ul>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <h4 class="mb-0 text-gray-800">
                    Sistem Informasi Kependudukan
                </h4>

            </nav>

            <!-- Main Content -->
            <div class="container-fluid">

                <?= $this->renderSection('content') ?>

            </div>

        </div>

        <!-- Footer -->
        <footer class="sticky-footer bg-white">

            <div class="container my-auto">

                <div class="copyright text-center my-auto">

                    <span>
                        Copyright &copy;
                        <?= date('Y') ?>
                        Sistem Kependudukan
                    </span>

                </div>

            </div>

        </footer>

    </div>

</div>

<!-- JQuery -->
<script src="<?= base_url('sb-admin-2/vendor/jquery/jquery.min.js') ?>"></script>

<!-- Bootstrap -->
<script src="<?= base_url('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- SB Admin 2 -->
<script src="<?= base_url('sb-admin-2/js/sb-admin-2.min.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('sb-admin-2/vendor/datatables/jquery.dataTables.min.js') ?>"></script>

<script src="<?= base_url('sb-admin-2/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

<script>
$(document).ready(function () {
    $('#dataTable').DataTable();
});
</script>

</body>
</html>
