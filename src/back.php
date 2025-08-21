<?php
// Connexion DB
$host = "localhost";
$dbname = "awa_bd";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupérer les données
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$type_client = $_POST['type_client'];
$telephone = $_POST['telephone'];
$adresse_mail = $_POST['adresse_mail'];
$mot_de_passe = $_POST['mot_de_passe'];

// Vérifier si l'adresse mail existe déjà
$check = $pdo->prepare("SELECT id_utilisateur FROM utilisateur WHERE adresse_mail = ?");
$check->execute([$adresse_mail]);

if ($check->rowCount() > 0) {
    echo "<script>alert('Cette adresse mail est déjà utilisée.'); window.location.href = 'register.html';</script>";
    exit();
}

// Hacher le mot de passe
$mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// Insérer l'utilisateur
$stmt = $pdo->prepare("INSERT INTO utilisateur (nom, prenom, type_client, telephone, adresse_mail, mot_de_passe)
VALUES (?, ?, ?, ?, ?, ?)");

try {
    $stmt->execute([$nom, $prenom, $type_client, $telephone, $adresse_mail, $mot_de_passe_hash]);

    // Redirection automatique vers la page de connexion
    header("Location: login.html");
    exit();
} catch (PDOException $e) {
    echo "Erreur lors de l'inscription : " . $e->getMessage();
}
?>
