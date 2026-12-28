<?php 

include "koneksi.php";

$nama = $_POST['nama'];
$asal_sekolah = $_POST['asal_sekolah'];
$id_jalur_masuk=0;
$nomor_hp = $_POST['nomor'];
$alamat = $_POST['alamat'];
$jk = $_POST['jenis_kelamin'];
$agamaa = $_POST['agamaa'];

//INSERT DATA KE TABEL TB_CALONSISWA
//mysqli_query memiliki 2 parameter -> 1) Koneksi; 2) Query-nya
$query = "INSERT INTO tb_calonsiswa (nama,asal_sekolah,id_jalur_masuk,nomor_hp,alamat,jenis_kelamin,agama) VALUES ('$nama','$asal_sekolah','$id_jalur_masuk','$nomor_hp','$alamat','$jk','$agamaa')";
mysqli_query ($koneksi,$query);

echo "Nama : ".$nama."<br>";
echo "Asal Sekolah : ".$asal_sekolah."<br>";
echo "Jalur Masuk : ".$id_jalur_masuk."<br>";
echo "Nomor HP : ".$nomor_hp."<br>";
echo "Alamat : ".$alamat."<br>";
echo "Jenis Kelamin : ".$jk."<br>";
echo "Agama : ".$agamaa."<br>";

?>
