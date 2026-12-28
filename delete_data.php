<?php

//Masukkan koneksi
include 'koneksi.php';
//Ambil data id dari URL menggunakan method GET
$id = $_GET['id'];
//Buat Query
$query = "DELETE FROM tb_calonsiswa WHERE id_siswa='$id'";
//Jalankan querynya
$delete = mysqli_query($koneksi, $query);
//direct kembali ke halaman tampil_data.php
header("Location: tampil_data.php?s=2");




?>