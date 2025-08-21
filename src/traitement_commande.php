<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=awa_bd;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Données principales du formulaire
    $id_utilisateur = $_POST['id_utilisateur'] ?? null;
    $date_commande = $_POST['date_commande'] ?? null;
    $type_transaction = $_POST['type_transaction'] ?? null;
    $adresse_livraison = $_POST['adresse_livraison'] ?? null;

    // Données des articles
    $id_vetements = $_POST['id_vetement'] ?? [];
    $quantites = $_POST['quantite'] ?? [];
    $categories = $_POST['categorie'] ?? [];

    // Validation des données
    if (
        !is_array($id_vetements) || !is_array($quantites) || !is_array($categories) ||
        count($id_vetements) !== count($quantites) ||
        count($id_vetements) !== count($categories)
    ) {
        throw new Exception("Données de commande invalides.");
    }

    // Génération d’un identifiant de transaction unique
    $id_transaction = uniqid('txn_');

    // Début de la transaction
    $pdo->beginTransaction();

    foreach ($id_vetements as $i => $id_vetement) {
        $quantite = (int)$quantites[$i];
        $categorie = $categories[$i];

        // Vérification du stock
        $stockCheck = $pdo->prepare("SELECT quantite_en_stock FROM stock WHERE id_vetement = ?");
        $stockCheck->execute([$id_vetement]);
        $currentStock = $stockCheck->fetchColumn();

        if ($currentStock === false) {
            throw new Exception("Produit $id_vetement non trouvé en stock.");
        }

        if ($currentStock < $quantite) {
            throw new Exception("Stock insuffisant pour le produit $id_vetement.");
        }

        // Insertion de la commande
        $stmt = $pdo->prepare("INSERT INTO commande (
            id_utilisateur,
            id_vetement,
            quantite,
            categorie,
            date_commande,
            id_transaction,
            type_transaction,
            statut_transaction,
            adresse_livraison,
            statut_livraison
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $id_utilisateur,
            $id_vetement,
            $quantite,
            $categorie,
            $date_commande,
            $id_transaction,
            $type_transaction,
            'en attente',
            $adresse_livraison,
            'en préparation'
        ]);

        // Récupération de l'ID de la commande insérée
        $id_commande = $pdo->lastInsertId();

        // Insertion de la livraison liée à cette commande
        $livraisonStmt = $pdo->prepare("INSERT INTO livraison (id_commande, statut, adresse_livraison) VALUES (?, ?, ?)");
        $livraisonStmt->execute([$id_commande, 'en préparation', $adresse_livraison]);

        // Mise à jour du stock
        $updateStockStmt = $pdo->prepare("UPDATE stock SET quantite_en_stock = quantite_en_stock - ? WHERE id_vetement = ?");
        $updateStockStmt->execute([$quantite, $id_vetement]);
    }

    // Validation de la transaction
    $pdo->commit();

    // Message de confirmation
    echo <<<HTML
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Commande validée</title>
        <script>
            localStorage.removeItem('cart');
            setTimeout(() => { window.location.href = "nouveautes.html"; }, 2000);
        </script>
    </head>
    <body>
        <h2>Votre commande a été validée avec succès !</h2>
        <p>Vous allez être redirigé...</p>
    </body>
    </html>
    HTML;

} catch (Exception $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Erreur : " . $e->getMessage());
}
exit;
?>
