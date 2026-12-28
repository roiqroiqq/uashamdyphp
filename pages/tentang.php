<?php
$nama = "Hamdy Roiqul Fikri";
$jurusan = "Teknik Informatika";
$semester = "Semester 3";
?>

<div class="text-center container py-5">

    <div class="info-header">
        <h1>Tentang Saya</h1>
    </div>

    <div class="card shadow-sm border-0 mx-auto profil-card">
        <div class="card-body text-center p-5">

            <h2 class="fw-bold profil-nama">
                <?= $nama; ?>
            </h2>

            <p class="profil-jurusan fw-semibold">
                <?= $jurusan; ?>
            </p>

            <p>
                saya adalah seorang mahasiswa yang sedang menempuh pendidikan di jurusan Teknik Informatika. Saat ini saya berada di semester 3, Saya sedang belajar membuat websire menggunakan bahasa pemrograman PHP dan Bootsrap.
            </p>

            <a href="index.php?page=home" class="btn btn-kembali mt-3">
                Kembali ke Home
            </a>
        </div>
    </div>

</div>