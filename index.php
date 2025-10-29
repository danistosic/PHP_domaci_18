<?php
session_start();
include 'baza.php';


$sql = "SELECT * FROM proizvodi";
$result = $conn->query($sql);

if (!$result) {
    die("Greška pri dohvaćanju proizvoda: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Glavna</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; }
        nav { background: #222; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        .container { display: flex; flex-wrap: wrap; justify-content: center; padding: 30px; }
        .card { border: 1px solid #ccc; padding: 20px; margin: 15px; width: 250px; border-radius: 5px; text-align: center; }
        a.btn { background: #007bff; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; display: inline-block; }
        a.btn:hover { background: #0056b3; }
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

<div class="container">
    <?php if ($result->num_rows < 1): ?>
        <p>Nema proizvoda u bazi.</p>
    <?php endif; ?>

    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['ime']); ?></h3>
            <p><?php echo htmlspecialchars($row['opis']); ?></p>
            <p>Cijena: <?php echo htmlspecialchars($row['cijena']); ?></p>
            <p>Na stanju: <?php echo htmlspecialchars($row['kolicina']); ?></p>
            <p><?php echo ($row['kolicina'] > 0) ? "Ima na stanju" : "Nema na stanju"; ?></p>
            <a class="btn" href="proizvod.php?id=<?php echo $row['id']; ?>">Pogledaj proizvod</a>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>



