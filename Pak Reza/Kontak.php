<!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kontak</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include "inc/navbar.php"; ?>
    <header>
        <h1>Kontak Kami</h1>
        <p>
            <small>Hubungi Kami atau lapor pada kami</small>
        </p>
    </header>
    <hr />
    <div class="content">
        <form action="" method="post" enctype="multipart/form-data">
            <label for="Nama_Lengkap">Nama Lengkap: </label>
            <input type="text" name="Nama_Lengkap" id="Nama_Lengkap" required minlength="3"/>
            <label for="Nama_Panggilan">Nama Panggilan: </label>
            <input type="text" name="Nama_Panggilan" id="Nama_Panggilan" required minlength="3"/>
            <label for="E-mail">Alamat <i>E-mail</i> (Surel): </label>
            <input type="email" name="E-mail" id="E-mail" requred />
            <label for="Pesan">Pesan: </label>
            <textarea name="Pesan" id="Pesan" required></textarea>
            <button type="submit" value="Kirim Pesan!">Kirim Pesan!</button>
        </form>
    </div>
    <?php include "inc/footer.php"; ?>
    
</body>
</html>