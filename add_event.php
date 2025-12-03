<?php
session_start();

// ==========================================
// 1. SÉCURITÉ : VÉRIFICATION ADMIN
// ==========================================
// Si l'utilisateur n'est pas admin, on le redirige vers le login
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
// 3. TRAITEMENT DU FORMULAIRE
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Insertion sécurisée
        $stmt = $conn->prepare("INSERT INTO events (title, description, event_date) VALUES (?, ?, ?)");
        $stmt->execute([
            $_POST['title'], 
            $_POST['desc'], 
            $_POST['date']
        ]);
        
        // Alerte JS et redirection vers la liste des événements
        echo "<script>
                alert('Événement ajouté avec succès !'); 
                window.location='manage_events.php';
              </script>";
    } catch(PDOException $e) {
        $error = "Erreur lors de l'ajout : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Ajouter un Événement</title>
  <style>
    :root { 
        --accent: #00d1ff; 
        --success: #2ed573; 
        --dark: #0b0f14;
        --card-bg: rgba(15, 23, 32, 0.95);
    }
    
    body { 
        margin: 0; 
        font-family: 'Segoe UI', Arial, sans-serif; 
        color: #e6eef6; 
        background: #0b0f14 url('img.gif') center/cover fixed no-repeat; 
    }
    
    .container { max-width: 700px; margin: 50px auto; padding: 0 20px; }
    
    /* HEADER NAVIGATION */
    header { 
        padding: 15px 30px; 
        background: rgba(0,0,0,0.8); 
        backdrop-filter: blur(5px); 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        border-bottom: 1px solid rgba(255,255,255,0.1); 
    }
    
    .logo { font-weight: bold; font-size: 18px; color: var(--accent); }
    
    .nav-btn { 
        text-decoration: none; 
        color: white; 
        font-size: 14px;
        border: 1px solid rgba(255,255,255,0.2); 
        padding: 8px 15px; 
        border-radius: 6px; 
        margin-left: 10px;
        transition: 0.3s;
    }
    .nav-btn:hover { background: rgba(255,255,255,0.1); border-color: white; }

    /* FORMULAIRE */
    h1 { text-align: center; color: var(--accent); margin-bottom: 30px; }

    .form-box { 
        background: var(--card-bg); 
        padding: 40px; 
        border-radius: 12px; 
        border: 1px solid rgba(255,255,255,0.1); 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    
    label { 
        display: block; 
        margin-bottom: 8px; 
        color: var(--accent); 
        font-weight: 600;
        font-size: 14px;
    }
    
    input, textarea { 
        width: 100%; 
        padding: 12px; 
        margin-bottom: 20px; 
        background: rgba(0, 0, 0, 0.3); 
        border: 1px solid #444; 
        color: white; 
        border-radius: 8px; 
        box-sizing: border-box; /* Important pour ne pas dépasser */
        font-family: inherit;
        transition: 0.3s;
    }
    
    input:focus, textarea:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 10px rgba(0, 209, 255, 0.2);
    }
    
    button { 
        width: 100%; 
        padding: 15px; 
        background: var(--success); 
        border: none; 
        border-radius: 8px; 
        color: #052028; 
        font-weight: bold; 
        cursor: pointer; 
        font-size: 16px; 
        transition: 0.3s;
        margin-top: 10px;
    }
    
    button:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(46, 213, 115, 0.4);
    }

    .error-msg {
        background: rgba(255, 71, 87, 0.2);
        color: #ff4757;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #ff4757;
        text-align: center;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">Admin > Ajout</div>
    <div>
        <a href="manage_events.php" class="nav-btn">Cancel / Retour Liste</a>
        <a href="admin.php" class="nav-btn">Dashboard</a>
    </div>
  </header>

  <main class="container">
    <h1>📅 Planifier un nouvel événement</h1>
   
    <div class="form-box">
      <!-- Affichage des erreurs PHP s'il y en a -->
      <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
      
      <form method="POST">
        <label for="title">Titre de l'événement</label>
        <input type="text" id="title" name="title" placeholder="Ex: Webinaire sur le Phishing" required>
        
        <label for="desc">Description détaillée</label>
        <textarea id="desc" name="desc" rows="5" placeholder="Détails du sujet, intervenants..." required></textarea>
        
        <label for="date">Date et Heure</label>
        <input type="datetime-local" id="date" name="date" required>
        
        <button type="submit">Enregistrer l'événement</button>
      </form>
    </div>
  </main>
</body>
</html>