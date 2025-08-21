<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// les champs du formulaire 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['adresse_mail']) && !empty($_POST['mot_de_passe'])) {
        $mail = trim($_POST['adresse_mail']);
        $pass = $_POST['mot_de_passe'];

        // Connexion BDD
        $host = "localhost";
        $dbname = "awa_bd";
        $dbuser = "root";
        $dbpass = "";

        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $dbuser, $dbpass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Vérifier si utilisateur existe
            $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE adresse_mail = ?");
            $stmt->execute([$mail]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // DEBUG
            if ($user) {
                echo "<h3>✅ Utilisateur trouvé :</h3>";
                echo "Email trouvé : " . $user['adresse_mail'] . "<br>";
                echo "Mot de passe haché (en base) : " . $user['mot_de_passe'] . "<br>";
                echo "Mot de passe saisi : " . $pass . "<br>";

                if (password_verify($pass, $user['mot_de_passe'])) {
                    echo "<strong>✅ Mot de passe valide !</strong><br>";

                    
                    $_SESSION['user_id'] = $user['id_utilisateur'];
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['type_client'] = $user['type_client'];

                    // Redirection si succès
                    header("Location: index.html");
                    exit();
                } else {
                    echo "<strong>❌ Mot de passe invalide.</strong>";
                    exit();
                }
            } else {
                echo "<strong>❌ Aucun utilisateur trouvé avec cet email.</strong>";
                exit();
            }

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }

    } else {
        echo "Veuillez remplir tous les champs.";
    }

} else {
    echo "Méthode non autorisée.";
}
?>
