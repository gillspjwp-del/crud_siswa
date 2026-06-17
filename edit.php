<?php

include 'config/koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM siswa WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Data Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h3 class="mb-0">
                Edit Data Siswa
            </h3>

        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= $data['id']; ?>">

                <div class="mb-3">

                    <label class="form-label">Nama</label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        value="<?= $data['nama']; ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">NIS</label>

                    <input
                        type="text"
                        name="nis"
                        class="form-control"
                        value="<?= $data['nis']; ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Kelas</label>

                    <input
                        type="text"
                        name="kelas"
                        class="form-control"
                        value="<?= $data['kelas']; ?>"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Jurusan</label>

                    <input
                        type="text"
                        name="jurusan"
                        class="form-control"
                        value="<?= $data['jurusan']; ?>"
                        required>

                </div>

                <button type="submit" class="btn btn-primary">
                    Update
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>