<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama      = htmlspecialchars(trim($_POST["nama"]));
    $no_matrik = htmlspecialchars(trim($_POST["no_matrik"]));
    $program   = htmlspecialchars(trim($_POST["program"]));
    $jantina   = htmlspecialchars(trim($_POST["jantina"]));
    $telefon   = htmlspecialchars(trim($_POST["telefon"]));
    $alamat    = str_replace(["\r", "\n"], " ", htmlspecialchars(trim($_POST["alamat"])));

    $rekod = implode("|", [$nama, $no_matrik, $program, $jantina, $telefon, $alamat]) . PHP_EOL;

    file_put_contents("biodata.txt", $rekod, FILE_APPEND | LOCK_EX);

    header("Location: papar.php?status=berjaya");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
