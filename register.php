<?php
session_start();
include 'baza.php';

$greska = null;
$uspjeh = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $sifra = $_POST['sifra'] ?? '';
    $ponovi = $_POST['ponovi'] ?? '';

    
    if (empty($email) || empty($sifra) || empty($ponovi)) {
        die("Sva polja su obavezna!");
    }

    if ($sifra !== $ponovi) {
        die("Šifre se ne podudaraju!");
    }

    
    $email = $conn->real_escape_string($email);
    $sifra = $conn->real_escape_string($sifra);

    
    $provjera = $conn->query("SELECT id FROM korisnici WHERE email = '$email'");
    if ($provjera && $provjera->num_rows > 0) {
        die("Korisnik s tom email adresom već postoji!");
    }

    
    $hash = password_hash($sifra, PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO korisnici (email, sifra) VALUES ('$email', '$hash')";
    if (!$conn->query($sql)) {
        die("Greška pri unosu u bazu: " . $conn->error);
    }

    $uspjeh = "Uspješna registracija! Sada se možete prijaviti.";
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 0; }
        nav { background: #222; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        form { margin-top: 60px; display: inline-block; text-align: left; }
        input { display: block; margin: 10px 0; padding: 8px; width: 250px; }
        button { background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; }
        button:hover { background: #0056b3; }
        p { margin-top: 15px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php">Glavna</a>
    <a href="login.php">Login</a>
</nav>

<form method="post" action="">
    <label>Email adresa</label>
    <input type="email" name="email" required>

    <label>Šifra</label>
    <input type="password" name="sifra" required>

    <label>Ponovi šifru</label>
    <input type="password" name="ponovi" required>

    <button type="submit">Registruj me</button>
</form>

<?php if($uspjeh): ?>
    <p style="color:green;"><?php echo $uspjeh; ?></p>
<?php endif; ?>

</body>
</html>


