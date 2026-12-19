<?php
$current = basename($_SERVER['PHP_SELF']);

?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    
    <a href="<?= $base_url ?>dashboard.php" class="brand-link">
        <span class="brand-text font-weight-light">
            Medical App
        </span>
    </a>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    <?= htmlspecialchars($_SESSION['nama_pegawai'] ?? 'User'); ?>
                </a>
                <small class="text-light">
                    <?= htmlspecialchars($_SESSION['role'] ?? '-'); ?>
                </small>
            </div>
        </div>

        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column"
                data-widget="treeview"
                role="menu">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="<?= $base_url ?>dashboard.php"
                       class="nav-link <?= $current=='dashboard.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- PENGATURAN -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>
                            Pengaturan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>pengaturan/institusi.php"
                                class="nav-link <?= $current=='institusi.php' ? 'active' : '' ?>">
                                <p>Institusi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= $base_url ?>pengaturan/jenis_bayar.php"
                                class="nav-link <?= $current=='jenis_bayar.php' ? 'active' : '' ?>">
                                <p>Jenis Bayar</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= $base_url ?>pengaturan/kelas_kamar.php"
                                class="nav-link <?= $current=='kelas_kamar.php' ? 'active' : '' ?>">
                                <p>Kelas Kamar</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- DATA -->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-folder"></i>
                        <p>
                            Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>data/kasir.php"
                                class="nav-link <?= $current=='kasir.php' ? 'active' : '' ?>">
                                <p>Petugas / Kasir</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= $base_url ?>data/dokter.php"
                                class="nav-link <?= $current=='dokter.php' ? 'active' : '' ?>">
                                <p>Dokter</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= $base_url ?>data/asisten.php"
                                class="nav-link <?= $current=='asisten.php' ? 'active' : '' ?>">
                                <p>Asisten</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= $base_url ?>data/pasien.php"
                                class="nav-link <?= $current=='pasien.php' ? 'active' : '' ?>">
                                <p>Pasien Rawat Inap</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- RINCIAN DAN LAPORAN-->
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-procedures"></i>
                        <p>
                            Rincian dan Laporan
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>rincian/daftar_rincian_pasien.php" class="nav-link">
                                <p>Daftar Rincian Pasien</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>rincian/daftar_uang_muka.php" class="nav-link">
                                <p>Daftar Uang Muka</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>rincian/rekap_dokter.php" class="nav-link">
                                <p>Rekap HR Dokter</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $base_url ?>rincian/rekap_asisten.php" class="nav-link">
                                <p>Rekap HR Asisten</p>
                            </a>
                        </li>
                    </ul>

                </li>

                <!-- UAT KHUSUS ADMINISTRATOR-->
                <?php if($_SESSION['role'] === 'administrator'): ?>
                <li class="nav-item">
                    <a
                        href="<?= $base_url ?>uat_medical_app.php" 
                        class="nav-link">
                            <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>
                            UAT Medical App
                        </p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a href="<?= $base_url ?>logout.php"
                        class="nav-link">
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>