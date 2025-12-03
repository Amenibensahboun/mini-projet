<?php
// 1. ACTIVER LE DÉBOGAGE (Pour voir pourquoi la page est blanche)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Si l'utilisateur n'est pas connecté, on le vire
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Récupérer le niveau (S'il n'existe pas, on met "Débutant" par défaut pour éviter l'erreur)
$userLevel = isset($_SESSION['level']) ? $_SESSION['level'] : 'Débutant';

// Connexion à la base ADMIN (pour lire les cours)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cybersecurity_admin";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer tous les cours
    $stmt = $conn->query("SELECT * FROM courses");
    $courses = $stmt->fetchAll();

} catch(PDOException $e) {
    die("<h1 style='color:red'>ERREUR BDD : " . $e->getMessage() . "</h1>");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Catalogue des Cours</title>
    <style>
        :root{ --accent:#00d1ff; --dark:#0b0f14; --text:#e6eef6; }
        body{ margin:0; font-family: 'Segoe UI', sans-serif; background: #0b0f14 url('img.gif') center/cover fixed; color: var(--text); }
        
        header { 
            background: rgba(0,0,0,0.8); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--accent); 
        }
        
        .level-badge { 
            background: var(--accent); color: #000; padding: 5px 10px; border-radius: 15px; font-weight: bold; 
        }

        .container { max-width: 1000px; margin: 40px auto; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }

        .card { 
            background: rgba(15, 23, 32, 0.9); border: 1px solid rgba(255,255,255,0.1); padding: 20px; border-radius: 10px; transition: 0.3s; display: flex; flex-direction: column; justify-content: space-between;
        }
        .card:hover { transform: translateY(-5px); border-color: var(--accent); }
        
        /* Style pour les cours recommandés */
        .recommande { border: 2px solid #2ed573; position: relative; }
        .recommande::before { content: "✅ RECOMMANDÉ POUR VOUS"; position: absolute; top: -12px; left: 15px; background: #2ed573; color: black; font-size: 10px; padding: 2px 8px; font-weight: bold; border-radius: 4px; }

        h3 { color: var(--accent); margin-top: 0; }
        .btn { display: inline-block; background: var(--accent); color: black; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none; font-weight: bold; margin-top: 15px; }
        .btn:hover { background: white; }
    </style>
</head>
<body>

    <header>
        <div style="font-size: 20px; font-weight: bold;">CyberSecure Academy</div>
        <div style="display: flex; align-items: center; gap: 15px;">
            <span>Niveau : <span class="level-badge"><?= htmlspecialchars($userLevel) ?></span></span>
            <a href="events.php" style="color:var(--accent); text-decoration:none; border:1px solid var(--accent); padding:5px 10px; border-radius:5px;">📅 Agenda</a>
            <a href="logout.php" style="color:#ff4757; text-decoration:none;">Déconnexion</a>
        </div>
    </header>

    <div class="container">
        <h1>📚 Catalogue des cours</h1>

        <!-- Vérification si aucun cours n'existe -->
        <?php if (count($courses) == 0): ?>
            <div style="text-align:center; padding:50px; background:rgba(255,0,0,0.1); border:1px solid red;">
                <h2>Aucun cours trouvé dans la base de données !</h2>
                <p>Connectez-vous en <strong>Admin</strong> pour ajouter des cours.</p>
            </div>
        <?php else: ?>
            
            <div class="grid">
                <?php foreach($courses as $course): ?>
                    <?php 
                        // On vérifie si le cours correspond au niveau de l'utilisateur
                        $isRecom = ($course['level'] === $userLevel);
                    ?>
                    <div class="card <?= $isRecom ? 'recommande' : '' ?>">
                        <div>
                            <h3><?= htmlspecialchars($course['title']) ?></h3>
                            <span style="font-size:12px; background:#333; padding:2px 6px; border-radius:4px;">
                                Niveau : <?= htmlspecialchars($course['level']) ?>
                            </span>
                            <p><?= htmlspecialchars(substr($course['description'], 0, 100)) ?>...</p>
                        </div>
                        <a href="voir_cours.php?id=<?= $course['id'] ?>" class="btn">Accéder au cours</a>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </div>
</body>
</html>