<?php 
require_once "koneksi.php";
session_start();
session_regenerate_id();

if (isset($_POST["login-yuk"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $q_login = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($q_login) > 0) {
        $user = mysqli_fetch_assoc($q_login);
    
        if ($user['email'] == $email && $user['password'] == $password) {
            $_SESSION["Email"] = $user['email'];
            $_SESSION["Nama"] = $user['nama'];
            header("Location: dashboard.php");
        } else {
            header("Location: Login.php");
        
        }
    
    }
    $mysqli->close();
} 
?>

<!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        main form{
            padding: 10px 10px 10px 10px;
        }
        .label{
            font-weight: bold;
            display: flex;
        }
    </style>
</head>
<body>
    <header class="text-center bg-danger text-light p-5 mb-5">
        <?php
         require_once "inc/navbar.php"; ?>
    </header>
    <main>
    <div class="container">
        <div class="row">
            <div class="col-3">
            </div>
            <div class="col-6">
            </div>
                <div class="card">
                    <div class="card-header">
                        <h1 class="text-center">Login</h1>
                    </div>
                    <div class="card-body">
                        <div class="mt-2">
                            <form action="" onsubmit="return validasi()" method="post">
                                <label class="label" for="email">E-mail: </label>
                                <input type="text" id="email" name="email" class="form-control" required>
                                <span id="emailError"class="text-danger" style="display: none;">E-mail tidak valid!</span>
                        </div>
                        <div class="mt-2">
                            <label class="label" for="password">Password: </label>
                            <input type="password" id="password" class="form-control" name="password" required>
                            <span class="text-danger" id="passwordError" style="display: none;">Password harus terdiri dari 8 karakter, termasuk satu huruf besar, satu huruf kecil satu angka dan satu karakter khusus.</span>
                        </div>
                        <div class="mt-2 text-end">
                            <button type="submit" name="login-yuk" class="btn btn-success text-light">Login</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
            <div class="col-2"></div>
        </div>
    </div>
    </main>
    <footer class="text-center mt-5 bg-danger text-light p-5"><h3>&copy; Dio Damar Danendra</h3></footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>