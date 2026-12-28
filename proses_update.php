<?php

include "koneksi.php";

// Ambil data dari form
$id = $_POST['id'];
$nama = $_POST['nama'];
$asal_sekolah = $_POST['asal_sekolah'];
$jalur_masuk = $_POST['jalur_masuk'];
$nomor = $_POST['nomor_hp'];
$alamat = $_POST['alamat'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];

// Query update
$query = "UPDATE tb_calonsiswa SET
            nama='$nama',
            asal_sekolah='$asal_sekolah',
            jalur_masuk='$jalur_masuk',
            nomor_hp='$nomor',
            alamat='$alamat',
            jenis_kelamin='$jenis_kelamin',
            agama='$agama'
          WHERE id_calonsiswa='$id'";

// Jalankan query
$update = mysqli_query($koneksi, $query);

// Cek berhasil atau gagal
if($update){
    header('Location: tampil_data.php?s=2');
} else {
    echo "Update data gagal!";
}
?>