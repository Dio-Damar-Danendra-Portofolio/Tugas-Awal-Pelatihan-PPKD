<?php 
    require_once "koneksi.php";
    $kueri = mysqli_query($conn, "SELECT profiles.id AS IDPengguna, profiles.foto, profiles.nama, 
    profiles.jabatan, profiles.deskripsi, more_profiles.id_profile, more_profiles.skill, 
    more_profiles.pengalaman, GROUP_CONCAT(more_profiles.skill SEPARATOR '<br>') AS skl, 
    GROUP_CONCAT(more_profiles.pengalaman SEPARATOR '<br>') AS pgl, GROUP_CONCAT(profiles.deskripsi SEPARATOR '<br>') AS dsk 
    FROM more_profiles
    INNER JOIN profiles on more_profiles.id_profile = profiles.id WHERE profiles.status = 1");
    $row = mysqli_fetch_assoc($kueri);
    $skills = ["HTML", "CSS", "JavaScript", "C", "Multimedia Skills"];
    $experiences = ["BINUS Kedaireka (09/2022 - 08/2023)", "Apprentice in Positive Republik (01/2018 - 03/2018)", "Application Developer and Product Owner in PT Spesial Karya Mandiri (08/2024 - Present)"];
    $latar_belakang = "I am Dio Damar Danendra, a Computer Science student at BINUS University, specializing in Software Engineering. I am known
                                for my meticulous adherence to rules and my eagerness to learn about emerging technologies.
                                My interests span HTML, CSS, editing skills, and robotics, reflecting my fluency in technology and proficiency in meeting
                                Global Standard Technical Competencies (GSTC) requirements. I am deeply passionate about robotics, multimedia, coding,
                                and web design, particularly in developing web-controlled robots and toys.";
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><?php echo isset($_SESSION["Nama"]) ? $_SESSION["Nama"] : ''; ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">Profile</a>
        </li>
        <li class="nav-item">
          <?php if(isset($_SESSION["Username"])){ ?>
          <a class="nav-link" href="logout.php" style="display=none;">Logout</a>
          <?php } else {?>
              <a class="nav-link" href="logout.php">Logout</a>
          <?php } ?>

        </li>
      </ul>
    </div>
  </div>
</nav>