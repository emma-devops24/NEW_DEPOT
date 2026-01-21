<?php
require "DB.php";

$sql = "UPDATE plats SET nom_plat=?, prix=?, date_plat=? WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['nom_plat'],
    $_POST['prix'],
    $_POST['date_plat'],
    $_POST['id']
]);

header("Location: Modifier.php");
?>
