<?php
session_start();
include 'baza.php';


if (isset($_POST['dodaj'])) {
    $id = $conn->real_escape_string($_POST['id']);
    $naziv = $_POST['naziv'];
    $cijena = $_POST['cijena'];

    if (!isset($_SESSION['korpa'])) {
        $_SESSION['korpa'] = [];
    }

    $_SESSION['korpa'][] = [
        'id' => $id,
        'naziv' => $naziv,
        'cijena' => $cijena
    ];

    header("Location: korpa.php");
    exit();
}


if (empty($_GET['id'])) {
    die("Proizvod nije pronađen.");
}

$id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT * FROM proizvodi WHERE id = '$id'";
$result = $conn->query($sql);

if (!$result || $result->num_rows !== 1) {
    die("Proizvod ne postoji.");
}

$proizvod = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($proizvod['ime']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin: 0; }
        nav { background: #222; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        a.btn, button { background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; text-decoration: none; }
        a.btn:hover, button:hover { background: #0056b3; }
        .content { margin-top: 50px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php">Glavna</a>
    <a href="korpa.php">Korpa</a>
    <?php if(isset($_SESSION['korisnik'])): ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</nav>

<div class="content">
    <h2><?php echo htmlspecialchars($proizvod['ime']); ?></h2>
    <p><?php echo htmlspecialchars($proizvod['opis']); ?></p>
    <p>Cijena proizvoda: <?php echo htmlspecialchars($proizvod['cijena']); ?></p>
    <p><?php echo ($proizvod['kolicina'] > 0) ? "Ima na stanju" : "Nema na stanju"; ?></p>

    <?php if(isset($_SESSION['korisnik'])): ?>
        <form method="post" action="">
            <input type="hidden" name="id" value="<?php echo $proizvod['id']; ?>">
            <input type="hidden" name="naziv" value="<?php echo htmlspecialchars($proizvod['ime']); ?>">
            <input type="hidden" name="cijena" value="<?php echo htmlspecialchars($proizvod['cijena']); ?>">
            <button type="submit" name="dodaj">Dodaj u korpu</button>
        </form>
    <?php else: ?>
        <a class="btn" href="login.php">Kliknite da se ulogujete kako bi dodali u korpu!</a>
    <?php endif; ?>
</div>

</body>
</html>



