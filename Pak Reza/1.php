<?php
// $ digunakan untuk membuat variabel

    $nama_depan = "Dio Damar"; 
    $nama_belakang = "Danendra"; 
    // int = kumpulan angka
    // float = desimal
    // varchar: kumpulan karakter angka dan lain-lain
    // boolean = true dan false (1 dan 0)
    $angkatan = 2025;
    $tinggi = 168.3;
    $umur = 20;
    $true = true;
    $false = false;

    // array: kumpulan variabel yang memiliki tipe data yang sama
    // Contoh array: Daftar kereta api Argo
    $kereta_api = ["Argo Muria", "Argo Sindoro", "Argo Lawu", "Argo Bromo Anggrek", "Argo Cheribon", "Argo Dwipangga", "Argo Wilis", "Argo Semeru"];

    echo "<p>$nama_depan"." $nama_belakang"."</p><br>";
    
    print_r($kereta_api);
    var_dump($true);
    var_dump($false);

    for ($i=0; $i < 3; $i++) { 
        echo "<br>";  
    }

    echo "<h1>Constant Variable di php</h1>";
    define("$mobil", "Nissan Grand Livina");
    echo $mobil;

    const motor = "Honda Supra X";

    echo $motor;
?>