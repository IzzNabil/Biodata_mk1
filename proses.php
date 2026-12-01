<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = htmlspecialchars(trim($_POST["nama"]));
    $no_matrik = htmlspecialchars(trim($_POST["no_matrik"]));
    $program   = htmlspecialchars(trim($_POST["program"]));
    $jantina   = htmlspecialchars(trim($_POST["jantina"]));
    $telefon   = htmlspecialchars(trim($_POST["telefon"]));
    $alamat    = str_replace(["\r", "\n"], " ", htmlspecialchars(trim($_POST["alamat"])));

    // Format satu rekod dalam satu baris (dipisahkan dengan '|')
    $rekod = implode("|", [$nama, $no_matrik, $program, $jantina, $telefon, $alamat]) . PHP_EOL;

    // Simpan ke dalam biodata.txt di dalam folder biodata_mk1
    file_put_contents("biodata.txt", $rekod, FILE_APPEND | LOCK_EX);

    // Terus bawa ke halaman papar.php
    header("Location: papar.php?status=berjaya");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>