<?php
include 'config/koneksi.php';

/* Tambah buku */
if(isset($_POST['tambah_buku'])){

    $kode_buku  = $_POST['kode_buku'];
    $judul_buku = $_POST['judul_buku'];
    $pengarang  = $_POST['pengarang'];
    $kategori   = $_POST['kategori'];
    $stok       = $_POST['stok'];

    $insert = mysqli_query($conn, "INSERT INTO buku
    (kode_buku, judul_buku, pengarang, kategori, stok)
    VALUES
    ('$kode_buku','$judul_buku','$pengarang','$kategori','$stok')");

    if($insert){

    echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data buku berhasil diupdate',
        confirmButtonColor: '#3085d6',
        timer: 1500,
        showConfirmButton: false
    });

    setTimeout(() => {
        window.location='buku.php';
    }, 1500);

    </script>";

        } else {

            echo mysqli_error($conn);

        }
    }

/* EDIT BUKU */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_buku'])) {

    $id_buku    = (int)$_POST['id_buku'];
    $kode_buku  = mysqli_real_escape_string($conn, $_POST['kode_buku']);
    $judul_buku = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $pengarang  = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $stok       = (int)$_POST['stok'];

    mysqli_query($conn, "UPDATE buku SET
    kode_buku='$kode_buku',
    judul_buku='$judul_buku',
    pengarang='$pengarang',
    kategori='$kategori',
    stok='$stok'
    WHERE id_buku='$id_buku'");

    echo "<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data buku berhasil diupdate',
        confirmButtonColor: '#3085d6'
    }).then(() => {
        window.location='buku.php';
    });
    </script>";
}

/* HAPUS BUKU */
if (isset($_GET['hapus_buku'])) {

    $id = (int)$_GET['hapus_buku'];

    mysqli_query($conn, "DELETE FROM buku WHERE id_buku='$id'");

    echo "<script>
            alert('Buku berhasil dihapus!');
            window.location='buku.php';
          </script>";
}

/* AMBIL DATA */
$data_buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku ASC");

/* EDIT DATA */
$edit_data = null;

if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id'");

    $edit_data = mysqli_fetch_assoc($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Data Buku</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: #dfe3f3;
            font-family: Arial, sans-serif;
        }

        /* NAVBAR  */

        .navbar-custom{
            background: #4f6edb;
            padding: 12px 30px;
        }

        .navbar-brand{
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        .navbar-brand:hover{
            color: white;
        }

        .nav-link{
            color: white !important;
            margin-left: 18px;
        }

        /*  CONTENT  */

        .container-buku{
            width: 92%;
            margin: 30px auto;
        }

        .judul-page{
            text-align: center;
            font-size: 40px;
            font-weight: bold;
            color: #2d2d2d;
            margin-bottom: 22px;
        }

        .card-table{
            background: white;
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .btn-tambah{
            background: #6f757d;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-tambah:hover{
            background: #5e646b;
            color: white;
        }

        .table{
            width: 100%;
            border-collapse: collapse;
        }

        .table thead{
            background: #d6e4f5 !important;
        }

        .table thead th{
            background: #d6e4f5 !important;
            color: black;
            padding: 14px;
            font-size: 13px;
        }

        tbody td{
            padding: 12px 10px;
            font-size: 13px;
            border-bottom: 1px solid #ececec;
        }

        tbody tr:hover{
            background: #f7f9fc;
        }

        .status-tersedia{
            color: black;
        }

        .status-menipis{
            color: black;
        }

        .status-habis{
            color: black;
        }

        .btn-edit{
            background: #0c5216;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover{
            background: #27a82b;
            color: white;
        }

        .btn-hapus{
            background: #f6d608;
            color: white;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 12px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-hapus:hover{
            background: #e07d00;
            color: white;
        }

        .container-edit{
            width: 100%;
            min-height: calc(100vh - 80px);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .card-edit{
            width: 100%;
            max-width: 950px;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .judul-edit{
            text-align: center;
            font-size: 38px;
            font-weight: bold;
            margin-bottom: 35px;
            color: #2d2d2d;
        }

        .card-edit label{
            font-weight: 600;
            margin-bottom: 8px;
            color: #444;
        }

        .card-edit .form-control,
        .card-edit .form-select{
            height: 52px;
            border-radius: 8px;
            font-size: 15px;
        }

        .aksi-wrapper {
            display: flex;
            gap: 8px;
        }

    </style>

</head>
<body>

<!--  NAVBAR  -->
<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container-fluid">

        <div class="d-flex align-items-center">

            <a class="navbar-brand" href="buku.php">
                Pustaka Digital
            </a>

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link active" href="buku.php">
                        Koleksi Buku
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="peminjaman.php">
                        Peminjaman
                    </a>
                </li>

            </ul>

        </div>

        <div>
            <a href="logout.php" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

    </div>

</nav>

<!--  CONTENT -->
<?php if(!$edit_data): ?>

<div class="container-buku">

    <!-- JUDUL -->
    <div class="judul-page">
        Koleksi Buku
    </div>

    <!-- BUTTON DI LUAR CARD -->
    <div class="d-flex justify-content-end mb-3">
        <button class="btn-tambah"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">
               + Tambah Koleksi
        </button>
    </div>

    <!-- CARD TABEL -->
    <div class="card-table">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>
                    <?php while($row = mysqli_fetch_assoc($data_buku)) :

                        $stok = $row['stok'];

                        if ($stok == 0) {
                            $status = "Habis";
                            $class = "status-habis";
                        }
                        elseif ($stok <= 5) {
                            $status = "Menipis";
                            $class = "status-menipis";
                        }
                        else {
                            $status = "Tersedia";
                            $class = "status-tersedia";
                        }

                    ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['kode_buku']; ?></td>
                        <td><?= $row['judul_buku']; ?></td>
                        <td><?= $row['pengarang']; ?></td>
                        <td><?= $row['kategori']; ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td class="<?= $class; ?>">
                            <?= $status; ?>
                        </td>
                        <td>
                            <div class="aksi-wrapper">
                                <a href="?edit=<?= $row['id_buku']; ?>"
                                   class="btn-edit">
                                    Edit
                                </a>
                                
                                <button class="btn-hapus"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalHapus<?= $row['id_buku']; ?>">
                                    Hapus
                                </button>
                            </div>

                            <!-- MODAL HAPUS -->
                            <div class="modal fade"
                                id="modalHapus<?= $row['id_buku']; ?>"
                                tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content border-0 rounded-4">

                                        <div class="modal-body text-center p-4">

                                            <h4 class="fw-bold mb-3">
                                                Hapus Buku?
                                            </h4>

                                            <p class="text-muted mb-4">
                                                Data buku akan dihapus permanen
                                            </p>

                                            <div class="d-flex justify-content-center gap-3">

                                                <button type="button"
                                                        class="btn btn-secondary px-4"
                                                        data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <a href="?hapus_buku=<?= $row['id_buku']; ?>"
                                                   class="btn btn-danger px-4">
                                                    Hapus
                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </td>
                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!--  MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-3">

            <div class="modal-header border-bottom">

                <h5 class="modal-title fw-bold">
                    Tambah Koleksi Buku
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <form method="POST">

                <div class="modal-body px-4 py-4">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Kode Buku</label>

                            <input type="text"
                                   name="kode_buku"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Jumlah Stok</label>

                            <input type="number"
                                   name="stok"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Judul Buku</label>

                        <input type="text"
                               name="judul_buku"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Pengarang</label>

                        <input type="text"
                               name="pengarang"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-2">

                        <label>Kategori</label>

                        <select name="kategori"
                                class="form-select">

                            <option value="Fiksi">Fiksi</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Matematika">Matematika</option>
                            <option value="Bahasa">Bahasa</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>

                        </select>

                    </div>

                </div>

                <div class="modal-footer border-top">

                    <button type="button"
                            class="btn btn-secondary px-4"
                            data-bs-dismiss="modal">
                        Kembali
                    </button>

                    <button type="submit"
                            name="tambah_buku"
                            class="btn btn-primary px-4">
                        Tambah
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<?php endif; ?>

<!-- MODAL EDIT -->
<?php if($edit_data): ?>

<div class="container-edit">

    <div class="card-edit">

        <form method="POST">

            <div class="judul-edit">
                Form Edit Buku
            </div>

            <input type="hidden"
                   name="id_buku"
                   value="<?= $edit_data['id_buku']; ?>">

            <div class="mb-3">

                <label>ID Buku</label>

                <input type="text"
                       class="form-control"
                       value="<?= $edit_data['id_buku']; ?>"
                       readonly>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Kode Buku</label>

                    <input type="text"
                           name="kode_buku"
                           class="form-control"
                           value="<?= $edit_data['kode_buku']; ?>"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Jumlah Stok</label>

                    <input type="number"
                           name="stok"
                           class="form-control"
                           value="<?= $edit_data['stok']; ?>"
                           required>

                </div>

            </div>

            <div class="mb-3">

                <label>Judul Buku</label>

                <input type="text"
                       name="judul_buku"
                       class="form-control"
                       value="<?= $edit_data['judul_buku']; ?>"
                       required>

            </div>

            <div class="mb-3">

                <label>Pengarang</label>

                <input type="text"
                       name="pengarang"
                       class="form-control"
                       value="<?= $edit_data['pengarang']; ?>"
                       required>

            </div>

            <div class="mb-4">

                <label>Kategori</label>

                <select name="kategori"
                        class="form-select">

                    <option value="Teknologi"
                    <?= ($edit_data['kategori']=='Teknologi') ? 'selected' : ''; ?>>
                    Teknologi
                    </option>

                    <option value="Matematika"
                    <?= ($edit_data['kategori']=='Matematika') ? 'selected' : ''; ?>>
                    Matematika
                    </option>

                    <option value="Bahasa"
                    <?= ($edit_data['kategori']=='Bahasa') ? 'selected' : ''; ?>>
                    Bahasa
                    </option>

                    <option value="Sains"
                    <?= ($edit_data['kategori']=='Sains') ? 'selected' : ''; ?>>
                    Sains
                    </option>

                    <option value="Sejarah"
                    <?= ($edit_data['kategori']=='Sejarah') ? 'selected' : ''; ?>>
                    Sejarah
                    </option>

                </select>

            </div>

            <div class="text-center">

                <a href="buku.php"
                   class="btn btn-secondary px-4">
                    Kembali
                </a>

                <button type="submit"
                        name="edit_buku"
                        class="btn btn-primary px-5">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>