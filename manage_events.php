<?php
session_start();

// ==========================================
// 1. SÉCURITÉ : VÉRIFICATION ADMIN
// ==========================================
// Si l'utilisateur n'est pas connecté ou n'est pas admin, on le vire.
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ==========================================
// 2. CONNEXION BDD (cybersecurity_admin)
// ==========================================
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cybersecurity_admin";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// ==========================================
// 3. LOGIQUE DE SUPPRESSION
// ==========================================
if (isset($_GET['delete_event'])) {
    $id = $_GET['delete_event'];
    // Requête préparée pour la sécurité
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
    
    // On recharge la page pour voir le changement
    header("Location: manage_events.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Gestion des Événements - Admin</title>
  <style>
    :root { 
        --accent: #00d1ff; 
        --danger: #ff4757; 
        --success: #2ed573;
        --dark: #0b0f14;
    }
    
    body { 
        margin: 0; 
        font-family: 'Segoe UI', Arial, sans-serif; 
        color: #e6eef6; 
        background: #0b0f14 url('img.gif') center/cover fixed no-repeat; 
    }
    
    .container { max-width: 1100px; margin: 36px auto; padding: 0 16px; }
    
    /* HEADER */
    header { 
        padding: 15px 30px; 
        background: rgba(0,0,0,0.8); 
        backdrop-filter: blur(5px); 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        border-bottom: 1px solid rgba(255,255,255,0.1); 
        position: sticky; top: 0; z-index: 100;
    }
    
    .btn-home { 
        text-decoration: none; 
        color: white; 
        font-weight: bold; 
        border: 1px solid rgba(255,255,255,0.2); 
        padding: 8px 16px; 
        border-radius: 6px; 
        transition: 0.3s;
    }
    .btn-home:hover { background: rgba(255,255,255,0.1); }

    /* TITRE ET ACTION */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .btn-add {
        background: var(--success);
        color: #000;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        box-shadow: 0 0 10px rgba(46, 213, 115, 0.3);
    }
    .btn-add:hover { transform: translateY(-2px); opacity: 0.9; }

    /* GRILLE */
    .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    
    .card { 
        background: rgba(15, 23, 32, 0.95); 
        border: 1px solid rgba(255,255,255,0.1); 
        padding: 25px; 
        border-radius: 12px; 
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
    
    .card h3 { margin-top: 0; color: var(--accent); margin-bottom: 10px; }
    .card p { color: #ccc; font-size: 14px; line-height: 1.5; }
    
    .event-date {
        color: var(--accent);
        font-weight: bold;
        margin-bottom: 15px;
        display: block;
        font-size: 0.9rem;
    }

    .btn-del { 
        display: inline-block; 
        margin-top: 15px; 
        padding: 10px 16px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-size: 14px; 
        font-weight: 600; 
        background: var(--danger); 
        color: white; 
        text-align: center;
        transition: 0.3s;
        border: none;
    }
    .btn-del:hover { background: #ff2e40; cursor: pointer; }

  </style>
</head>
<body>
  <header>
    <div style="font-weight:bold; font-size:18px; color: var(--accent);">🛡️ Admin Panel</div>
    <a href="admin.php" class="btn-home">Retour au Dashboard</a>
  </header>

  <main class="container">
    <div class="page-header">
        <h1>Gestion des Événements</h1>
        <!-- Bouton ajouté pour faciliter la vie de l'admin -->
        <a href="add_event.php" class="btn-add">+ Nouvel Événement</a>
    </div>
    
    <div class="grid">
      <?php
      // Récupération des événements triés par date
      $stmt = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
      $events = $stmt->fetchAll();

      if (count($events) > 0) {
        foreach($events as $e) {
          // Formatage de la date en Français (jour/mois/année Heure:Minute)
          $date = date('d/m/Y à H:i', strtotime($e['event_date']));
          
          echo '<div class="card">';
          echo '<div>';
          echo '<h3>' . htmlspecialchars($e['title']) . '</h3>';
          echo '<span class="event-date">📅 ' . $date . '</span>';
          echo '<p>' . htmlspecialchars($e['description']) . '</p>';
          echo '</div>';
          
          // Lien de suppression avec confirmation JS
          echo '<a class="btn-del" href="manage_events.php?delete_event=' . $e['id'] . '" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer cet événement ?\')">Supprimer l\'événement</a>';
          echo '</div>';
        }
      } else {
        echo '<p style="text-align:center; width:100%; color:#888;">Aucun événement planifié pour le moment.</p>';
      }
      ?>
    </div>
  </main>
</body>
</html>