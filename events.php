<?php
session_start();

// 1. SÉCURITÉ : Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. CONNEXION BDD (On se connecte à la base admin pour lire les events)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cybersecurity_admin";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Récupérer les événements futurs, triés par date la plus proche
    $stmt = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
    $events = $stmt->fetchAll();
    
} catch(PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda des Événements</title>
    <style>
        /* --- STYLE IDENTIQUE AU CATALOGUE --- */
        :root { 
            --accent: #00d1ff; 
            --dark: #0b0f14; 
            --text: #e6eef6; 
            --card-bg: rgba(15, 23, 32, 0.95);
        }

        body { 
            margin: 0; 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background: #0b0f14 url('img.gif') center/cover fixed no-repeat; 
            color: var(--text); 
        }
        
        /* HEADER */
        header { 
            background: rgba(0,0,0,0.8); 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid var(--accent); 
            backdrop-filter: blur(5px);
            position: sticky; top: 0; z-index: 100;
        }
        
        .logo { font-weight: bold; color: var(--accent); font-size: 20px; }
        
        .nav-link { 
            color: white; 
            text-decoration: none; 
            margin-left: 20px; 
            font-weight: bold; 
            border: 1px solid transparent;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .nav-link:hover { border-color: var(--accent); color: var(--accent); }
        .btn-logout { background: #ff4757; border: none; color: white; }
        .btn-logout:hover { background: #ff6b81; color: white; border-color: transparent;}

        /* CONTENU */
        .container { max-width: 900px; margin: 40px auto; padding: 20px; }
        
        h1 { 
            text-align: center; 
            color: var(--accent); 
            margin-bottom: 40px; 
            text-transform: uppercase; 
            letter-spacing: 1px;
        }

        .event-card {
            background: var(--card-bg);
            border: 1px solid rgba(255,255,255,0.1);
            border-left: 5px solid var(--accent);
            padding: 25px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.5);
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .event-card:hover { transform: translateX(5px); box-shadow: 0 5px 20px rgba(0, 209, 255, 0.2); }

        .date-badge {
            display: inline-block;
            background: var(--accent);
            color: #000;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 12px;
            box-shadow: 0 0 10px rgba(0, 209, 255, 0.4);
        }
        
        h2 { margin: 0 0 10px 0; font-size: 24px; color: white; }
        
        p { 
            color: #ccc; 
            line-height: 1.6; 
            margin: 0; 
            font-size: 16px;
        }

        .empty-state {
            text-align: center;
            padding: 50px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            color: #888;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">📅 Cyber Agenda</div>
        <nav>
            <a href="courscatalogue.php" class="nav-link">📚 Retour aux Cours</a>
            <a href="logout.php" class="nav-link btn-logout">Déconnexion</a>
        </nav>
    </header>

    <div class="container">
        <h1>Prochains Événements & Webinaires</h1>

        <?php if(count($events) > 0): ?>
            <?php foreach($events as $event): ?>
                <?php 
                    // Formatage de la date en français
                    $dateObj = new DateTime($event['event_date']);
                    $dateFormatted = $dateObj->format('d/m/Y à H:i');
                ?>
                <div class="event-card">
                    <div class="date-badge">
                        🕒 <?= $dateFormatted ?>
                    </div>
                    <h2><?= htmlspecialchars($event['title']) ?></h2>
                    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucun événement prévu pour le moment.</h3>
                <p>Revenez plus tard pour voir les nouvelles conférences et ateliers.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>