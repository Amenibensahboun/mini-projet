<?php
session_start();

// ==========================================
// 1. SÉCURITÉ : VÉRIFICATION ADMIN
// ==========================================
// Si l'utilisateur n'est pas connecté OU n'est pas admin, on le redirige vers le login.
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Admin - Tableau de bord</title>
  <style>
    :root { 
        --accent: #00d1ff; 
        --dark: #0b0f14; 
        --card: #0f1720aa; 
        --danger: #ff4757; 
        --success: #2ed573; 
    }
    
    * { box-sizing: border-box; }
    
    body { 
        margin: 0; 
        font-family: 'Inter', 'Segoe UI', sans-serif; 
        color: #e6eef6; 
        background: #0b0f14 url('img.gif') center/cover fixed no-repeat; 
    }
    
    /* HEADER */
    header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        padding: 16px 24px; 
        background: rgba(0,0,0,0.6); 
        backdrop-filter: blur(5px); 
        border-bottom: 1px solid rgba(255,255,255,0.1); 
        position: sticky; top: 0; z-index: 100;
    }
    
    .logo { 
        font-weight: 700; 
        font-size: 18px; 
        color: var(--accent);
        text-shadow: 0 0 10px rgba(0, 209, 255, 0.3);
    }
    
    nav a { 
        color: inherit; 
        text-decoration: none; 
        margin-left: 12px; 
        padding: 8px 12px; 
        border: 1px solid rgba(255,255,255,0.1); 
        border-radius: 8px; 
        font-size: 14px;
        transition: 0.3s;
    }
    
    nav a:hover { 
        background: rgba(255,255,255,0.1); 
        border-color: white;
    }
    
    /* CONTENU */
    .container { max-width: 1100px; margin: 36px auto; padding: 0 16px; }
    
    .hero { 
        text-align: center; 
        margin-bottom: 40px; 
        padding: 40px; 
        background: linear-gradient(180deg, rgba(15,23,32,0.9), rgba(5,9,14,0.8)); 
        border-radius: 12px; 
        border: 1px solid rgba(255,255,255,0.05); 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    
    .hero h1 { margin-top: 0; color: var(--accent); }
    
    /* GRILLE DE NAVIGATION */
    .nav-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
        gap: 20px; 
    }
    
    .nav-card { 
        display: flex; 
        flex-direction: column; 
        align-items: center; 
        justify-content: center;
        padding: 40px 20px; 
        background: rgba(15, 23, 32, 0.8); 
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px; 
        text-decoration: none; 
        color: white; 
        transition: 0.3s; 
        font-size: 18px; 
        font-weight: 600;
    }
    
    .nav-card:hover { 
        background: rgba(0, 209, 255, 0.1); 
        color: var(--accent); 
        border-color: var(--accent);
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,209,255,0.15); 
    }
    
    .nav-card span { 
        font-size: 40px; 
        margin-bottom: 15px; 
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">🛡️ CyberSecure Admin</div>
    <nav>
      <a href="courscatalogue.php">👀 Voir le site</a>
      <a href="logout.php" style="border-color: var(--danger); color: var(--danger);">Déconnexion</a>
    </nav>
  </header>

  <main class="container">
    <section class="hero">
      <h1>Tableau de Bord Administrateur</h1>
      <p>Bienvenue, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>. Gérez vos cours et événements ici.</p>
    </section>

    <div class="nav-grid">
      <!-- Gestion des COURS -->
      <a href="manage_courses.php" class="nav-card">
          <span>📚</span>
          Gestion des Cours
      </a>
      
      <a href="add_course.php" class="nav-card">
          <span>➕</span>
          Ajouter un Cours
      </a>

      <!-- Gestion des ÉVÉNEMENTS -->
      <a href="manage_events.php" class="nav-card">
          <span>📅</span>
          Gestion des Événements
      </a>
      
      <a href="add_event.php" class="nav-card">
          <span>➕</span>
          Ajouter un Événement
      </a>
    </div>
  </main>
</body>
</html>