<?php 
    require_once "koneksi.php";
    $kueri = mysqli_query($conn, "SELECT * FROM users WHERE id <= 3");
    $no = 1;
    $pengguna = mysqli_fetch_all($kueri, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List</title>
    <style>
        table, table tr{
            border-bottom: 2px solid #000000;
            border-top: 2px solid #000000;
            border-right: 2px solid #000000;
            border-left: 2px solid #000000;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
        </tr>
        <?php foreach ($pengguna as $data) : ?>
            <tr>
                <td><?php echo $no++;?></td>
                <td><?php echo $data['nama'];?></td>
                <td><?php echo $data['email'];?></td>
            </tr>
        <?php endforeach;?>
    </table>
</body>
</html>