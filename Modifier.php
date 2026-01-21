<?php
require "DB.php";

$plats = $pdo->query("SELECT * FROM plats ORDER BY date_plat")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/style.css">
    <title>Modifier plats</title>
</head>
<body>

<div class="container">
<h2>Modifier un plat</h2>

<?php foreach ($plats as $plat): ?>
<form method="POST" action="update_plat.php">
    <input type="hidden" name="id" value="<?= $plat['id'] ?>">

    <input type="text" name="nom_plat" value="<?= $plat['nom_plat'] ?>">
    <input type="number" name="prix" value="<?= $plat['prix'] ?>">
    <input type="date" name="date_plat" value="<?= $plat['date_plat'] ?>">

    <button type="submit">Modifier</button>
</form>
<hr>
<?php endforeach; ?>

</div>

</body>
</html>
