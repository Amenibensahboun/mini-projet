<?php
// 1. AFFICHER LES ERREURS (Indispensable pour déboguer la page blanche)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// 2. VÉRIFIER LA SESSION
// Si l'utilisateur n'est pas connecté, on le renvoie au login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 3. TRAITEMENT DU FORMULAIRE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- CALCUL DU SCORE ---
    $score = 0;
    // q1: b est la bonne réponse
    if (isset($_POST['q1']) && $_POST['q1'] === 'b') { $score++; }
    // q2: a est la bonne réponse
    if (isset($_POST['q2']) && $_POST['q2'] === 'a') { $score++; }
    // q3: c est la bonne réponse
    if (isset($_POST['q3']) && $_POST['q3'] === 'c') { $score++; }
    
    // --- DÉFINITION DU NIVEAU ---
    if ($score === 3) {
        $level = "Expert";
    } elseif ($score === 2) {
        $level = "Intermédiaire";
    } else {
        $level = "Débutant";
    }

    // --- MISE À JOUR BASE DE DONNÉES ---
    $servername = "localhost";
    $username_db = "root";
    $password_db = "";
    $dbname = "cybersecurity_users"; // Assurez-vous que c'est la bonne base

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // On met à jour le champ 'level' de l'utilisateur connecté
        $stmt = $conn->prepare("UPDATE users SET level = ? WHERE id = ?");
        $stmt->execute([$level, $_SESSION['user_id']]);

        // --- IMPORTANT : MISE À JOUR DE LA SESSION ---
        // On met à jour la session immédiatement pour que la redirection fonctionne
        $_SESSION['level'] = $level;

        // --- REDIRECTION ---
        // Si tout s'est bien passé, on va au catalogue
        header("Location: courscatalogue.php");
        exit;

    } catch(PDOException $e) {
        // En cas d'erreur, on l'affiche au lieu d'une page blanche
        die("<h2 style='color:red'>Erreur de mise à jour : " . $e->getMessage() . "</h2>");
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Test de Niveau Initial</title>
    <style>
        body { background: #0b0f14 url('img.gif') center/cover fixed; color: white; font-family: sans-serif; padding: 40px; display: flex; justify-content: center; }
        .container { width: 100%; max-width: 600px; background: rgba(0,0,0,0.85); padding: 30px; border-radius: 10px; border: 1px solid #00d1ff; box-shadow: 0 0 20px rgba(0, 209, 255, 0.2); }
        h1 { color: #00d1ff; text-align: center; margin-top: 0; }
        .question { margin-bottom: 25px; border-bottom: 1px solid #333; padding-bottom: 15px; }
        .question p { font-size: 18px; font-weight: bold; margin-bottom: 10px; }
        label { display: block; margin: 8px 0; cursor: pointer; padding: 5px; border-radius: 5px; transition: 0.2s; }
        label:hover { background: rgba(255,255,255,0.1); }
        input[type="radio"] { margin-right: 10px; transform: scale(1.2); }
        button { background: #00d1ff; border: none; padding: 15px; width: 100%; font-size: 18px; cursor: pointer; font-weight: bold; border-radius: 5px; color: #000; margin-top: 20px; transition: 0.3s; }
        button:hover { background: white; box-shadow: 0 0 15px #00d1ff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Évaluation Initiale</h1>
        <p style="text-align:center; color:#ccc;">Ce test n'apparaît qu'une seule fois pour personnaliser vos cours.</p>
        
        <form method="POST">
            <!-- Question 1 -->
            <div class="question">
                <p>1. Quel est le mot de passe le plus sécurisé ?</p>
                <label><input type="radio" name="q1" value="a" required> 123456</label>
                <label><input type="radio" name="q1" value="b"> P@ssw0rd!Secure (Correct)</label>
                <label><input type="radio" name="q1" value="c"> admin</label>
            </div>

            <!-- Question 2 -->
            <div class="question">
                <p>2. Que signifie Phishing ?</p>
                <label><input type="radio" name="q2" value="a" required> Vol d'infos par email trompeur (Correct)</label>
                <label><input type="radio" name="q2" value="b"> Un virus informatique</label>
                <label><input type="radio" name="q2" value="c"> Un logiciel de pêche</label>
            </div>

            <!-- Question 3 -->
            <div class="question">
                <p>3. À quoi sert un VPN ?</p>
                <label><input type="radio" name="q3" value="a" required> À nettoyer les virus</label>
                <label><input type="radio" name="q3" value="b"> À mettre l'ordi en veille</label>
                <label><input type="radio" name="q3" value="c"> À chiffrer la connexion (Correct)</label>
            </div>

            <button type="submit">Valider et Accéder aux Cours</button>
        </form>
    </div>
</body>
</html>