<?php
require "DB.php";

$pdo->prepare("DELETE FROM plats WHERE id=?")
    ->execute([$_GET['id']]);

header("Location: supprimer.php");
?>
