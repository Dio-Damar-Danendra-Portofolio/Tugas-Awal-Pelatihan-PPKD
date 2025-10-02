<?php
// Casting = pengubahan tipe data
    $kata = "Kirara Hanazono";
    $nama = "dio";
    $kota = "tangerang";
    echo ucfirst($nama)."<br>";
    echo ucfirst($kota)."<br>";
    echo strtoupper($kata)."<br>";

    const batas = 2;
    for ($i=0; $i < batas; $i++) { 
        echo "<br>";
    }

    $a = 14;
    $b = "Sarung";
    $c = 0.10;
    $d = true;

    $a = (string) $a;
    $b = (int) $b;
    $c = (string) $c;
    $d = (string) $d;

    echo "<h1>Casting (Pengubahan tipe data) di PHP</h1>";

    var_dump($a)."<br>";
    var_dump($b)."<br>";
    var_dump($c)."<br>";
    var_dump($d)."<br>";
?>