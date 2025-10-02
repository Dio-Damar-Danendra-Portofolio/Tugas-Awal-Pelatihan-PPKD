<?php 
    $a = 10;
    $b = 3;
    $tambah = $a + $b;
    echo "Totalnya adalah: " . $tambah."<br>";

    $nama = "Dio Damar Danendra";
    $password = "b!Nu$!@N202350C5";

    $pembanding = "3";
    $pembanding_bilangan_bulat = 3;

    if ($nama != $pembanding_bilangan_bulat) {
        echo "sama";  
    } else {
        echo "beda";
    } 

    echo "<br><br>";
    for ($i=1; $i <= 10; $i++) { 
        echo "Total I ada " . $i ."<br>";
    }
    
    //Untuk nilai yang berkurang

    for ($i=10; $i >=0 ; $i--) { 
        echo $i."<br>";
    }
?>