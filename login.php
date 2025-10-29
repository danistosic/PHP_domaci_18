<?php
session_start();
include 'baza.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $sifra = $_POST['sifra'] ?? '';

    
    if (empty($email) || empty($sifra)) {
        die("Molimo unesite email i šifru.");
    }

    
    $email = $conn->real_escape_string($email);
    $sifra = $conn->real_escape_string($sifra);

    
    $sql = "SELECT * FROM korisnici WHERE email = '$email'";
    $result = $conn->query($sql);

    if (!$result || $result->num_rows !== 1) {
        die("Korisnik ne postoji!");
    }

    $korisnik = $result->fetch_assoc();
    $hash = $korisnik['sifra'];

    
    if (!($sifra === $hash || password_verify($sifra, $hash))) {
        die("Pogrešan email ili šifra!");
    }

    
    $_SESSION['korisnik'] = $korisnik['email'];
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 0; }
        nav { background: #222; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        form { margin-top: 60px; display: inline-block; text-align: left; }
        input { display: block; margin: 10px 0; padding: 8px; width: 250px; }
        button { background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

<nav>
    <a href="index.php">Glavna</a>
    <a href="login.php">Login</a>
</nav>

<form method="post" action="">
    <label>Email adresa</label>
    <input type="text" name="email" required>
    <label>Šifra</label>
    <input type="password" name="sifra" required>
    <button type="submit">Uloguj me</button>
</form>

</body>
</html>




