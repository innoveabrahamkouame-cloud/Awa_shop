<?php
// Connexion DB
$pdo = new PDO("mysql:host=localhost;dbname=awa_bd;charset=utf8", "root", "");

// Récupération des livraisons
$sql = "SELECT l.id_livraison, l.statut, l.adresse_livraison, c.date_commande, v.nom AS nom_vetement
        FROM livraison l
        JOIN commande c ON l.id_commande = c.id_commande
        JOIN vetement v ON c.id_vetement = v.id_vetement
        ORDER BY l.id_livraison DESC";
$livraisons = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Suivi des livraisons</title>
  <style>
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background-color: #f4f4f4; }
  </style>
</head>
<body>
  <h2>Suivi des Livraisons</h2>
  <table>
    <tr>
      <th>ID Livraison</th>
      <th>Article</th>
      <th>Date Commande</th>
      <th>Adresse Livraison</th>
      <th>Statut</th>
    </tr>
    <?php foreach ($livraisons as $livraison): ?>
      <tr>
        <td><?= $livraison['id_livraison'] ?></td>
        <td><?= htmlspecialchars($livraison['nom_vetement']) ?></td>
        <td><?= $livraison['date_commande'] ?></td>
        <td><?= htmlspecialchars($livraison['adresse_livraison']) ?></td>
        <td><?= ucfirst($livraison['statut']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
