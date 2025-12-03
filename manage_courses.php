<?php
session_start();

// ==========================================
// 1. SÉCURITÉ : VÉRIFICATION ADMIN
// ==========================================
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ==========================================
// 2. CONNEXION BDD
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
if (isset($_GET['delete_course'])) {
    $id = $_GET['delete_course'];
    $stmt = $conn->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$id]);
    
    // Rafraichir la page
    header("Location: manage_courses.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Gestion des Cours - Admin</title>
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

    /* GRILLE DES COURS */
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
    
    .card h3 { margin-top: 0; color: var(--accent); margin-bottom: 10px; font-size: 20px; }
    
    .level-badge {
        display: inline-block;
        font-size: 12px;
        background: #333;
        color: #ccc;
        padding: 4px 8px;
        border-radius: 4px;
        margin-bottom: 15px;
        border: 1px solid #555;
    }

    .card p { color: #ccc; font-size: 14px; line-height: 1.5; flex-grow: 1; margin-bottom: 20px; }

    /* BOUTONS D'ACTION */
    .btn-group { display: flex; gap: 10px; }
    
    .btn { 
        flex: 1;
        padding: 10px; 
        border-radius: 6px; 
        text-decoration: none; 
        font-size: 14px; 
        font-weight: 600; 
        text-align: center;
        transition: 0.3s;
    }
    
    .btn-view { background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2); }
    .btn-view:hover { background: rgba(255,255,255,0.2); }
    
    .btn-del { background: var(--danger); color: white; border: 1px solid var(--danger); }
    .btn-del:hover { background: #ff2e40; }

  </style>
</head>
<body>
  <header>
    <div style="font-weight:bold; font-size:18px; color: var(--accent);">🛡️ Admin > Cours</div>
    <a href="admin.php" class="btn-home">Retour Dashboard</a>
  </header>

  <main class="container">
    <div class="page-header">
        <h1>Gestion des Cours</h1>
        <a href="add_course.php" class="btn-add">+ Nouveau Cours</a>
    </div>

    <div class="grid">
      <?php
      // Récupération des cours (les plus récents en premier)
      $stmt = $conn->query("SELECT * FROM courses ORDER BY id DESC");
      $courses = $stmt->fetchAll();

      if (count($courses) > 0) {
        foreach($courses as $c) {
          echo '<div class="card">';
          
          echo '<div>';
          echo '<h3>' . htmlspecialchars($c['title']) . '</h3>';
          echo '<span class="level-badge">Niveau : ' . htmlspecialchars($c['level']) . '</span>';
          
          // On coupe la description si elle est trop longue
          $desc = htmlspecialchars($c['description']);
          if (strlen($desc) > 100) $desc = substr($desc, 0, 100) . '...';
          echo '<p>' . $desc . '</p>';
          echo '</div>';

          echo '<div class="btn-group">';
          // Lien vers voir_cours.php pour vérifier l'affichage réel
          echo '<a class="btn btn-view" href="voir_cours.php?id=' . $c['id'] . '" target="_blank">👁️ Voir</a>';
          // Lien de suppression
          echo '<a class="btn btn-del" href="manage_courses.php?delete_course=' . $c['id'] . '" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce cours ?\')">Supprimer</a>';
          echo '</div>';
          
          echo '</div>';
        }
      } else {
        echo '<p style="grid-column: 1/-1; text-align: center; color: #888;">Aucun cours disponible. Commencez par en ajouter un !</p>';
      }
      ?>
    </div>
  </main>
</body>
</html>