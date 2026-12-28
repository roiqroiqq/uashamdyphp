<?php
$judul = "Kontak Saya";
$email = "apaaja@gmail.com";
$telepon = "081234567890";
$alamat = "pamekasan, jawa timur, indonesia";
?>

<div class="text-center container py-5">

    <div class="info-header">
        <h1><?= $judul; ?></h1>
    </div>

    <div class="card shadow-sm border-0 mx-auto profil-card">

        <div class="card-body p-5">

            <h2 class="fw-bold profil-nama mb-4">
                Informasi Kontak
            </h2>

            <div class="kontak-item">
                <div>
                    <span>Nomor Telepon</span>
                    <strong><?= $telepon; ?></strong>
                </div>
            </div>

            <div class="kontak-item">
                <div>
                    <span>Email</span>
                    <strong><?= $email; ?></strong>
                </div>
            </div>

            <div class="kontak-item">
                <div>
                    <span>Alamat</span>
                    <strong><?= $alamat; ?></strong>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="index.php?page=home" class="btn btn-kembali">
                    Kembali ke Home
                </a>
            </div>

        </div>
    </div>

</div>