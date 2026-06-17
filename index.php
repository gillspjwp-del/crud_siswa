<?php
include 'config/koneksi.php';

if(isset($_GET['keyword'])){

    $keyword = $_GET['keyword'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM siswa
        WHERE nama LIKE '%$keyword%'
        ORDER BY id ASC"
    );

}else{

    $query = mysqli_query(
        $conn,
        "SELECT * FROM siswa
        ORDER BY id ASC"
    );

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD Data Siswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">
                Data Siswa
            </h3>

        </div>


    <div class="card-body">

    <?php
    if(isset($_GET['pesan'])){

        switch($_GET['pesan']){

            case "tambah":
                echo '<div class="alert alert-success alert-dismissible fade show">
                        Data berhasil ditambahkan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                break;

            case "update":
                echo '<div class="alert alert-warning alert-dismissible fade show">
                        Data berhasil diperbarui.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                break;

            case "hapus":
                echo '<div class="alert alert-danger alert-dismissible fade show">
                        Data berhasil dihapus.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                break;

            case "gagal":
                echo '<div class="alert alert-secondary alert-dismissible fade show">
                        Operasi gagal dilakukan.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                      </div>';
                break;
        }
    }
    ?>

    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="tambah.php" class="btn btn-success">
            + Tambah Data
        </a>

        <form action="" method="GET" class="d-flex">

            <input
                type="text"
                name="keyword"
                class="form-control me-2"
                placeholder="Cari Nama..."
                value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>">

            <button type="submit" class="btn btn-primary me-2">
                Cari
            </button>

            <a href="index.php" class="btn btn-secondary">
                Reset
            </a>

        </form>

    </div>

    <table class="table table-bordered table-striped table-hover">

        <thead class="table-dark">

            <tr>

                <th width="60">No</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th width="170">Aksi</th>

            </tr>

        </thead>

        <tbody>

        <?php
        $no = 1;

        if(mysqli_num_rows($query) > 0){

            while($data = mysqli_fetch_assoc($query)){
        ?>

            <tr>

                <td><?= $no++; ?></td>
                <td><?= $data['nama']; ?></td>
                <td><?= $data['nis']; ?></td>
                <td><?= $data['kelas']; ?></td>
                <td><?= $data['jurusan']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $data['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </a>

                </td>

            </tr>

        <?php
            }

        }else{
        ?>

            <tr>

                <td colspan="6" class="text-center">
                    Data tidak ditemukan.
                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

    </div>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>