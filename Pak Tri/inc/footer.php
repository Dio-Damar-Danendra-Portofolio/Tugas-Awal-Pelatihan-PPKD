<?php 
    include "koneksi.php";
    $kueri = mysqli_query($conn, "SELECT profiles.id AS IDPengguna, profiles.foto, profiles.nama, 
    profiles.jabatan, profiles.deskripsi, more_profiles.id_profile, more_profiles.skill, 
    more_profiles.pengalaman, GROUP_CONCAT(more_profiles.skill SEPARATOR '<br>') AS skl, 
    GROUP_CONCAT(more_profiles.pengalaman SEPARATOR '<br>') AS pgl, GROUP_CONCAT(profiles.deskripsi SEPARATOR '<br>') AS dsk 
    FROM profiles 
    RIGHT JOIN more_profiles on more_profiles.id_profile = profiles.id WHERE profiles.status = 0 AND profiles.status = 1");
    $row = mysqli_fetch_assoc($kueri);
    $skills = ["HTML", "CSS", "JavaScript", "C", "Multimedia Skills"];
    $experiences = ["BINUS Kedaireka (09/2022 - 08/2023)", "Apprentice in Positive Republik (01/2018 - 03/2018)", "Application Developer and Product Owner in PT Spesial Karya Mandiri (08/2024 - Present)"];
    $latar_belakang = "I am Dio Damar Danendra, a Computer Science student at BINUS University, specializing in Software Engineering. I am known
                                for my meticulous adherence to rules and my eagerness to learn about emerging technologies.
                                My interests span HTML, CSS, editing skills, and robotics, reflecting my fluency in technology and proficiency in meeting
                                Global Standard Technical Competencies (GSTC) requirements. I am deeply passionate about robotics, multimedia, coding,
                                and web design, particularly in developing web-controlled robots and toys.";
    $nama = "Dio Damar Danendra";
?>

<footer class="bg-primary p-3 text-white align-items-center justify-content-center"> Copyright 2025 &copy; <?php echo isset($row['nama']) ? $row['nama'] : "Lorem ipsum";  ?></footer>