<?php
/* // ================== KONEKSI DATABASE ================== */
$conn = mysqli_connect("localhost", "root", "", "perpustakaan");

if (!$conn) {
    die("Koneksi gagal : " . mysqli_connect_error());
}

/* // ================== TAMBAH PEMINJAMAN ================== */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_peminjaman'])) {

    $kode_peminjaman = mysqli_real_escape_string($conn, $_POST['kode_peminjaman']);
    $peminjam        = mysqli_real_escape_string($conn, $_POST['peminjam']);
    $judul_buku      = mysqli_real_escape_string($conn, $_POST['judul_buku']);
    $tanggal_pinjam  = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];

    $status = "Dipinjam";

    mysqli_query($conn, "INSERT INTO peminjaman 
    (kode_peminjaman, peminjam, judul_buku, tanggal_pinjam, tanggal_kembali, status)
    VALUES
    ('$kode_peminjaman','$peminjam','$judul_buku','$tanggal_pinjam','$tanggal_kembali','$status')");

    // stok buku berkurang
    mysqli_query($conn, "UPDATE buku 
                         SET stok = stok - 1
                         WHERE judul_buku='$judul_buku'");

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data peminjaman berhasil ditambahkan!',
        confirmButtonColor: '#2563eb'
    }).then(() => {
        window.location='peminjaman.php';
    });
    </script>
    ";
}

/* // ================== KEMBALIKAN BUKU ================== */
if (isset($_GET['selesai'])) {

    $id = (int)$_GET['selesai'];

/* ambil judul buku */
    $ambil = mysqli_query($conn, "SELECT judul_buku FROM peminjaman 
                                  WHERE id_peminjaman='$id'");

    $data_buku = mysqli_fetch_assoc($ambil);

    $judul = $data_buku['judul_buku'];

/* update status */
    mysqli_query($conn, "UPDATE peminjaman 
                         SET status='Dikembalikan'
                         WHERE id_peminjaman='$id'");

/* tambah stok buku */
    mysqli_query($conn, "UPDATE buku 
                         SET stok = stok + 1
                         WHERE judul_buku='$judul'");

    echo "
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>

    <script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Buku berhasil dikembalikan!',
        confirmButtonColor: '#2563eb'
    }).then(() => {
        window.location='peminjaman.php';
    });
    </script>
    ";
}

/* AMBIL DATA */
$data = mysqli_query($conn, "SELECT * FROM peminjaman ORDER BY id_peminjaman ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <title>Peminjaman Buku</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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

        /* CONTENT  */

        .container-peminjaman{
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

        .header-table{
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }

        .btn-tambah{
            background: #6f757d;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            font-size: 13px;
            text-decoration: none;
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
        .btn-kembalikan{
            background: #1987f6;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            text-decoration: none;
        }

        .btn-selesai{
            background: #0ecf5b;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
        }

    </style>

</head>
<body>

<!-- Navbar -->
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

<!-- FORM TAMBAH -->

<?php if(isset($_GET['tambah'])) : ?>

<div class="container-peminjaman">

    <div class="card-table"
         style="max-width:800px; margin:auto; padding:40px;">

        <h2 class="text-center fw-bold mb-4">
            Form Data Peminjaman
        </h2>

        <form method="POST">

            <div class="mb-3">

                <label>Kode Peminjaman</label>

                <input type="text"
                       name="kode_peminjaman"
                       class="form-control"
                       required>

            </div>

            <div class="mb-3">

                <label>Nama Peminjam</label>

                <input type="text"
                       name="peminjam"
                       class="form-control"
                       required>

            </div>
<div class="mb-3">

    <label>Pilih Buku</label>

    <select name="judul_buku"
            class="form-select"
            required>

        <option value="">
            Pilih Buku Tersedia
        </option>

        <?php
        $buku = mysqli_query($conn, "SELECT * FROM buku WHERE stok > 0");

        while($bk = mysqli_fetch_assoc($buku)) :
        ?>

        <option value="<?= $bk['judul_buku']; ?>">
            <?= $bk['judul_buku']; ?> - Stok: <?= $bk['stok']; ?>
        </option>

        <?php endwhile; ?>

    </select>

</div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Tanggal Pinjam</label>

                    <input type="date"
                           name="tanggal_pinjam"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Tanggal Kembali</label>

                    <input type="date"
                           name="tanggal_kembali"
                           class="form-control"
                           required>

                </div>

            </div>

            <div class="text-center mt-4">

                <a href="peminjaman.php"
                   class="btn btn-secondary px-4">

                    Kembali

                </a>

                <button type="submit"
                        name="tambah_peminjaman"
                        class="btn btn-primary px-4">

                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

<?php exit; endif; ?>

<!--  TABEL -->

<div class="container-peminjaman">

    <div class="judul-page">
        Database Peminjaman
    </div>

    <!-- button biar diluar card -->
<div class="d-flex justify-content-end mb-3">

    <a href="?tambah=1"
       class="btn-tambah">

        <i class="bi bi-file-earmark-plus"></i>
        Catat Peminjaman

    </a>

</div>

<!-- CARD TABEL -->
<div class="card-table">

    <div class="table-responsive">

        <table class="table align-middle">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($data)) :
                ?>

                <tr>

                    <td><?= $no++; ?></td>

                    <td><?= $row['kode_peminjaman']; ?></td>

                    <td><?= $row['peminjam']; ?></td>

                    <td><?= $row['judul_buku']; ?></td>

                    <td><?= $row['tanggal_pinjam']; ?></td>

                    <td><?= $row['tanggal_kembali']; ?></td>

                    <td><?= $row['status']; ?></td>

                    <td>

<?php if($row['status'] != 'Dikembalikan') : ?>

    <button class="btn-kembalikan border-0"
            onclick="konfirmasiKembali(<?= $row['id_peminjaman']; ?>)">

        Kembalikan

    </button>

<?php else : ?>

    <button class="btn-selesai">

        Selesai

    </button>

<?php endif; ?>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function konfirmasiKembali(id){

    Swal.fire({
        title: 'Yakin?',
        text: 'Buku akan dikembalikan',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#1987f6',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Kembalikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){

            window.location = 'peminjaman.php?selesai=' + id;

        }

    });

}

</script>
</body>
</html>