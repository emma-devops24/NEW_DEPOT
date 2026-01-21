<?php
require "DB.php";
$plats = $pdo->query("SELECT * FROM plats")->fetchAll();
?>

<div class="container">
<h2>Supprimer un plat</h2>

<?php foreach ($plats as $plat): ?>
    <p>
        <?= $plat['nom_plat'] ?> -
        <a href="delete_plat.php?id=<?= $plat['id'] ?>" 
           onclick="return confirm('Supprimer ce plat ?')">
           Supprimer
        </a>
    </p>
<?php endforeach; ?>
</div>
