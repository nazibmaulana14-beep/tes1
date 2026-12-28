<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = "SELECT * FROM tb_calonsiswa WHERE id_calonsiswa='$id_calonsiswa'";
$data = mysqli_query($koneksi, $query);

$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Siswa</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow rounded-4">
                <div class="card-body p-4">

                    <h4 class="text-center mb-4">Update Data Siswa</h4>

                    <form action="proses_update.php" method="POST">

                        <!-- Hidden ID -->
                        <input type="hidden" name="id" value="<?= $d['id_calonsiswa']; ?>">

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text"
                                   class="form-control"
                                   name="nama"
                                   value="<?= $d['nama']; ?>"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                        </div>

                        <!-- Asal Sekolah -->
                        <div class="mb-3">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text"
                                   class="form-control"
                                   name="asal_sekolah"
                                   value="<?= $d['asal_sekolah']; ?>"
                                   placeholder="Masukkan asal sekolah"
                                   required>
                        </div>

                        <!-- Jalur Masuk -->
                        <div class="mb-3">
                            <label class="form-label">Jalur Masuk</label>
                            <input type="text"
                                   class="form-control"
                                   name="jalur_masuk"
                                   value="<?= $d['jalur_masuk']; ?>"
                                   placeholder="Masukkan jalur masuk"
                                   required>
                        </div>
sa
                        <!-- Nomor HP -->
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="tel"
                                   class="form-control"
                                   name="nomor_hp"
                                   value="<?= $d['nomor_hp']; ?>"
                                   placeholder="Masukkan nomor HP"
                                   required>
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea class="form-control"
                                      name="alamat"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap"
                                      required><?= $d['alamat']; ?></textarea>
                        </div>

                        <!-- Jenis Kelamin -->
                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Kelamin</label>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       value="Perempuan"
                                       <?php if($d['jenis_kelamin'] == "Perempuan") echo "checked"; ?>>

                                <label class="form-check-label">Perempuan</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input"
                                       type="radio"
                                       name="jenis_kelamin"
                                       value="Laki-Laki"
                                       <?php if($d['jenis_kelamin'] == "Laki-Laki") echo "checked"; ?>>

                                <label class="form-check-label">Laki-Laki</label>
                            </div>
                        </div>

                        <!-- Agama -->
                        <div class="mb-4">
                            <label class="form-label">Agama</label>

                            <select class="form-select" name="agama" required>

                                <option value="">--- Pilih Agama ---</option>

                                <option value="ISLAM" <?php if($d['agama']=="ISLAM") echo "selected"; ?>>
                                    ISLAM
                                </option>

                                <option value="KATOLIK" <?php if($d['agama']=="KATOLIK") echo "selected"; ?>>
                                    KATOLIK
                                </option>

                                <option value="HINDU" <?php if($d['agama']=="HINDU") echo "selected"; ?>>
                                    HINDU
                                </option>

                                <option value="BUDHA" <?php if($d['agama']=="BUDHA") echo "selected"; ?>>
                                    BUDHA
                                </option>

                                <option value="KONGHUCU" <?php if($d['agama']=="KONGHUCU") echo "selected"; ?>>
                                    KONGHUCU
                                </option>

                                <option value="KRISTEN" <?php if($d['agama']=="KRISTEN") echo "selected"; ?>>
                                    KRISTEN
                                </option>

                            </select>
                        </div>

                        <!-- Tombol -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary" name="kirim">
                                Update Data
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>