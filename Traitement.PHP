<?php
require "db.php";

if (
    isset($_POST['nom_plat'], $_POST['prix'], $_POST['date_plat'])
) {
    $nom = htmlspecialchars($_POST['nom_plat']);
    $prix = intval($_POST['prix']);
    $date = $_POST['date_plat'];

    $sql = "INSERT INTO plats (nom_plat, prix, date_plat)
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
