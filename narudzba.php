<?php
session_start();
include 'baza.php';

if (!isset($_SESSION['korisnik'])) {
    die("Morate biti ulogirani da biste izvršili narudžbu.");
}

if (empty($_SESSION['korpa'])) {
    die("Korpa je prazna, nema što naručiti.");
}

$korisnik = $_SESSION['korisnik'];
$datum = date('Y-m-d H:i:s');


$ukupno = 0;
foreach($_SESSION['korpa'] as $stavka) {
    $ukupno += $stavka['cijena'];
}


$sql = "INSERT INTO narudzbine (korisnik_email, datum, ukupno)
        VALUES ('$korisnik', '$datum', '$ukupno')";

if (!$conn->query($sql)) {
    die("Greška pri unosu narudžbine: " . $conn->error);
}

$narudzbina_id = $conn->insert_id;


foreach($_SESSION['korpa'] as $stavka) {
    $id = $conn->real_escape_string($stavka['id']);
    $naziv = $conn->real_escape_string($stavka['naziv']);
    $cijena = $conn->real_escape_string($stavka['cijena']);

    $sql_stavka = "INSERT INTO stavke_narudzbine (narudzbina_id, proizvod_id, naziv, cijena)
                   VALUES ('$narudzbina_id', '$id', '$naziv', '$cijena')";
    $conn->query($sql_stavka);
}


unset($_SESSION['korpa']);
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Narudžba potvrđena</title>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 100px; }
        a { text-decoration: none; color: white; background: #007bff; padding: 10px 20px; border-radius: 5px; }
        a:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h2>Hvala na kupnji!</h2>
    <p>Vaša narudžbina je uspješno zaprimljena.</p>
    <a href="index.php">Natrag na početnu</a>
</body>
</html>

