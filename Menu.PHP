<?php
require "DB.PHP";
$plats = $pdo->query("SELECT * FROM plats")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Plat du jour</title>
</head>
<body>

<div class="menu-jour">
    <h2>Plat du jour</h2>

    <?php if (count($plats) > 0): ?>
        <?php foreach ($plats as $plat): ?>
            <p><strong><?= htmlspecialchars($plat['nom_plat']) ?></strong></p>
            <p class="prix"><?= $plat['prix'] ?> FCFA</p>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun plat prévu aujourd’hui</p>
    <?php endif; ?>
</div>
<style>
.menu-jour {
    background: white;
    padding: 25px;
    border-radius: 8px;
    margin: 50px auto;
    max-width: 500px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.menu-jour h2 {
    margin-bottom: 15px;
}

.prix {
    font-size: 20px;
    font-weight: bold;
    color: #27ae60;
}

</style>
</body>
</html>
