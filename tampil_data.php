<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Calon Siswa</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables Bootstrap 5 -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow rounded-4">
        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Data Calon Siswa</h4>
                <a href="index.php" class="btn btn-primary btn-sm">+ Tambah Data</a>
            </div>

            <div class="table-responsive">
                <table id="myTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>NO</th>
                            <th>Nama</th>
                            <th>Asal Sekolah</th>
                            <th>Jalur Masuk</th>
                            <th>Nomor HP</th>
                            <th>Alamat</th>
                            <th>Jenis Kelamin</th>
                            <th>Agama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include "koneksi.php";

                        $query = "SELECT tb_calonsiswa.*, tb_jalur_masuk.jalur_masuk AS id_jalur_masuk
                        FROM tb_calonsiswa
                        JOIN tb_jalur_masuk ON tb_calonsiswa.id_jalur_masuk= tb_jalur_masuk.id_jalur_masuk";
                        $data = mysqli_query($koneksi, $query);
                        $no = 1;

                        while ($d = mysqli_fetch_assoc($data)){
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><?php echo $d['nama'] ?></td>
                            <td><?php echo $d['asal_sekolah'] ?></td>
                            <td><?php echo $d['id_jalur_masuk'] ?></td>
                            <td><?php echo $d['nomor_hp'] ?></td>
                            <td><?php echo $d['alamat'] ?></td>
                            <td class="text-center"><?php echo $d['jenis_kelamin'] ?></td>
                            <td class="text-center"><?php echo $d['agama'] ?></td>
                            <td class="text-center">
                                <a href="update_data.php?id=2<?php echo $d['id_siswa'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_data.php?id=2<?php echo $d['id_siswa'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#myTable').DataTable({
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan MENU data",
                info: "Menampilkan START sampai END dari TOTAL data",
                paginate: {
                    next: "Next",
                    previous: "Previous"
                }
            }
        });
    });
</script>

</body>
</html>