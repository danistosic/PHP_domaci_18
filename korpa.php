<?php
session_start();


if(isset($_POST['isprazni'])) {
    unset($_SESSION['korpa']);
    header("Location: korpa.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Vaša korpa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; text-align: center; }
        nav { background: #222; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; }
        table { margin: 40px auto; border-collapse: collapse; width: 80%; max-width: 700px; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background: #f4f4f4; }
        button, a.btn { background: #007bff; color: white; border: none; padding: 8px 12px; border-radius: 4px; text-decoration: none; }
        button:hover, a.btn:hover { background: #0056b3; }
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

<h2>Vaša korpa</h2>

<?php if(empty($_SESSION['korpa'])): ?>
    <p>Korpa je prazna.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Naziv</th>
            <th>Cijena</th>
        </tr>
        <?php 
        $ukupno = 0;
        foreach($_SESSION['korpa'] as $stavka): 
            $ukupno += $stavka['cijena'];
        ?>
        <tr>
            <td><?php echo htmlspecialchars($stavka['naziv']); ?></td>
            <td><?php echo htmlspecialchars($stavka['cijena']); ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <th>Ukupno:</th>
            <th><?php echo number_format($ukupno, 2); ?> CHF</th>
        </tr>
    </table>

    <form method="post" action="korpa.php">
        <button type="submit" name="isprazni">Isprazni korpu</button>
    </form>

     <form method="post" action="narudzba.php">
        <button type="submit" name="zavrsi">Završi kupnju</button>
    </form>

<?php endif; ?>

</body>
</html>

