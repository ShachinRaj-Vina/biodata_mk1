<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = $_POST['nama'];
    $id = $_POST['id'];
    $umur = $_POST['umur'];
    $jantina = $_POST['jantina'];
    $kursus = $_POST['kursus'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];

    // Save student biodata in session
    $_SESSION['biodata'] = [
        "nama" => $nama,
        "id" => $id,
        "umur" => $umur,
        "jantina" => $jantina,
        "kursus" => $kursus,
        "email" => $email,
        "alamat" => $alamat
    ];

    // Go to papar.php
    header("Location: papar.php");
    exit();

} else {
    echo "Invalid request!";
}

?>