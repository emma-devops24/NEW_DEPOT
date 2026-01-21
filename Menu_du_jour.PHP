<?php
require "DB.php";

$sql = "SELECT * FROM plats WHERE date_plat = CURDATE()";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$plats = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Location: Menu.php");

?>
