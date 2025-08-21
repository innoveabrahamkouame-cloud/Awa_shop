<?php
try {
    // Connexion à la base de données
    $pdo = new PDO('mysql:host=localhost;dbname=awa_bd;charset=utf8', 'root', '');

    $stmt = $pdo->prepare("
        INSERT INTO vetement (nom, prix, couleur, taille, categorie, stock, date_creation)
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    // Exécution avec les valeurs du formulaire
    $stmt->execute([
        $_POST['nom'],
        $_POST['prix'],
        $_POST['couleur'],
        $_POST['taille'],
        $_POST['categorie'],
        $_POST['stock']
    ]);

    // Redirection vers la page nouveauté
    header('Location: nouveautes.html');
    exit;

} catch (PDOException $e) {
    // Affichage d'une erreur en cas d'échec
    echo "Erreur : " . $e->getMessage();
}
?>
