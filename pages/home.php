<?php

/** @var mysqli $koneksi */
$title = "SELAMAT DATANG DI HALAMAN UTAMA";
?>

<!-- AREA SAMBUTAN -->
<section class="home-hero mb-4">
    <div class="hero-label">WEBSITE DAFTAR MAHASISWA</div>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>

    <p class="hero-subtitle">
        website ini dibuat untuk UAS pemograman
    </p>

    <a href="pages/tambah.php" class="btn btn-tambah-mahasiswa">
        <span class="me-2"></span>
        Tambah Data Mahasiswa
    </a>
    </div>
</section>

<!-- DAFTAR MAHASISWA -->
<section class="daftar-mahasiswa">

    <div class="judul-daftar">
        <h2>Daftar Mahasiswa</h2>
    </div>

    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM mahasiswa");

    if (!$query) {
        die("Query database gagal: " . mysqli_error($koneksi));
    }
    ?>

    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle tabel-mahasiswa mb-0">

            <thead>
                <tr>
                    <th>Nama Depan</th>
                    <th>Nama Belakang</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = mysqli_fetch_assoc($query)) {

                    $id = $row['id'];
                    $nama_lengkap = $row['nama_lengkap'];
                    $nama = explode(" ", $nama_lengkap);
                    $nama_depan = $nama[0];
                    $nama_belakang = "";

                    if (isset($nama[1])) {
                        $nama_belakang = $nama[1];
                    }
                ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($nama_depan, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($nama_belakang, ENT_QUOTES, 'UTF-8'); ?>
                        </td>

                        <td class="text-center">
                            <div class="aksi-tombol">

                                <a href="index.php?page=show&id=<?= $id; ?>"
                                    class="btn btn-show">
                                    Show
                                </a>

                                <a href="index.php?page=edit&id=<?= $id; ?>"
                                    class="btn btn-edit">
                                    Edit
                                </a>

                                <a href="pages/hapus.php?id=<?= $id; ?>"
                                    class="btn btn-hapus"
                                    onclick="return confirm('apakah anda yakin ingin menghapus data ini?')">
                                    Hapus
                                </a>

                            </div>
                        </td>
                    </tr>

                <?php
                }
                ?>
            </tbody>

        </table>
    </div>
</section>