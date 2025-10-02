<?php 
require_once "koneksi.php";
session_start();
session_regenerate_id();

if (!isset($_SESSION['Email'])) {
    header("Location: Login.php");
} 

$pilihProfil = mysqli_query($conn, "SELECT * FROM profiles");
$rows = mysqli_fetch_all($pilihProfil, MYSQLI_ASSOC);

if (isset($_GET['idDelete'])) {
    $id = $_GET['idDelete'];
    $periksaFoto = mysqli_query($conn, "SELECT foto FROM profiles WHERE id = $idEdit");
    $rowFoto = mysqli_fetch_assoc($periksaFoto);
    if ($rowFoto && file_exists("assets/uploads/" . $rowFoto['foto'])) {
        unlink("assets/uploads/" . $rowFoto['foto']);
        $delete = mysqli_query($conn, "DELETE FROM profiles WHERE id = $id");
    }
    if ($delete) {
        header("Location: profile.php");
    }
}

if (isset($_GET['1'])) {
    $id = $_GETT['id'];
    $status = $_POST['status'];
    $update_0 = mysqli_query($conn, "UPDATE profiles SET status = 0");
    $update_1 = mysqli_query($conn, "UPDATE profiles SET status = $status WHERE id = $id");
    if ($update_1) {
        header("Location: profile.php");
    } else {
        header("Location: profile.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</head>
<body>
    <?php require "inc/navbar.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col-3">
            </div>
            <div class="col-6">
                    <div class="card">
                        <div class="card-header text-center fw-bold">Manage Profile</div>
                        <div class="card-body">
                            <div class="mt-1 mb-1">
                                <a href="add_edit_profile.php" class="btn btn-primary">Create</a>
                            </div>
                            <div class="table table-responsive">
                                <table class="table table-bordered">
                                    <tr>
                                        <th>No</th>
                                        <th>Foto</th>
                                        <th>Nama Lengkap</th>
                                        <th>Jabatan</th>
                                        <th>Deskripsi</th>
                                        <th>Pengaturan</th>
                                    </tr>
                                    <?php
                                    $no = 1;
                                    foreach ($rows as $row) { ?>
                                    <tr>
                                        <td><?php echo $no++ ?></td>
                                        <td>
                                            <img src="assets/uploads/<?php echo $row ['foto']?>" width="135" alt="">
                                        </td>
                                        <td><?php echo $row['nama']; ?></td>
                                        <td><?php echo $row['jabatan']; ?></td>
                                        <td><?php echo $row['deskripsi']; ?></td>
                                        <td>
                                            <a href="add_edit_profile.php?idEdit=<?php echo base64_encode($row['id']) ?>" class="btn btn-success btn-sm">Sunting</a>
                                            <a onclick="hapus()" href="profile.php?idDelete=<?php echo base64_encode($row['id'])?>" class="btn btn-danger btn-sm">Hapus</a>
                                            <form action="?idSt=<?php echo $row['id']?>" method="post">
                                                <input type="radio" onchange="this.form.submit()" <?php echo isset($row['status']) && $row['status'] == 1 ? 'checked' : '' ?> id="status">
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-3">

            </div>
        </div>
    </div>
    <script>
        function hapus() {
            document.querySelectorAll(".btn .btn-danger .btn-sm").href = "profile.php?idDelete=<?php echo base64_encode($row['id'])?>";
            var pertanyaan = window.confirm("Apakah Anda yakin untuk menghapus profil ini?");
            return pertanyaan;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>