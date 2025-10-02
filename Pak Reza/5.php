<!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        button{
            cursor: pointer;
        }
        .alert{
            color: red;
        }
    </style>
    <script>
        var masukan = document.querySelectorAll("input");
    </script>
</head>
<body>
    <?php 
        if (isset($_GET['login'])) {
            $email = $_GET['email'];
            $password = $_GET['password'];
           
            $email_table = "diodamar14102000@gmail.com";
            $password_table = "b!Nu$!@N202350C5";
        
            if ($email == $email_table and $password == $password_table) {
                echo "Anda Berhasil Login";
            } else {
                header("Location:4.php?error=login");
            }
        }
    ?>
    <div class="login">
        <?php if (isset($_GET['error'])): ?>
        <p class="alert">Ups, password atau e-mail Anda salah... </p>
        <?php endif; ?>
        <form action="" method="post">
            <label for="email">E-mail: </label>
            <input type="email" name="email" id="email" placeholder="Masukkan E-mail Anda" required>
            <?php 
                for ($i=0; $i < 2; $i++) { 
                   echo "<br>";
                }
            ?>
            <label for="password">Password: </label>
            <input type="password" name="password" id="password" placeholder="Masukkan E-mail Anda" required>
            <?php 
                for ($i=0; $i < 2; $i++) { 
                   echo "<br>";
                }
            ?>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>