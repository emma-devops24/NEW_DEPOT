<?php
require "DB.PHP";

if (
    isset($_POST['nom_plat'], $_POST['Prix'], $_POST['date_plat'])
) {
    $nom = htmlspecialchars($_POST['nom_plat']);
    $prix = intval($_POST['Prix']);
    $date = $_POST['date_plat'];

    $sql = "INSERT INTO plat (nom_Plat, Prix, date_Plat)
            VALUES (:nom, :prix, :date)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $nom,
        ':prix' => $prix,
        ':date' => $date
    ]);

    header("Location: admin.php?success=1");
    exit();
} else {
    echo "Formulaire incomplet";
}
