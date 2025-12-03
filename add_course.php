<?php
session_start();

// ==========================================
// 1. SÉCURITÉ : VÉRIFICATION ADMIN
// ==========================================
// Si l'utilisateur n'est pas connecté ou n'est pas admin, on le redirige.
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
        $stmt = $conn->prepare("INSERT INTO courses (title, description, level, link) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST['title'], 
            $_POST['desc'], 
            $_POST['level'], 
            $_POST['link']
        ]);
        
        echo "<script>
                alert('Cours ajouté avec succès !'); 
                window.location='manage_courses.php';
              </script>";
    } catch(PDOException $e) {
        $error = "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <title>Ajouter un Cours</title>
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
    
    input, textarea, select { 
        width: 100%; 
        padding: 12px; 
        margin-bottom: 20px; 
        background: rgba(0, 0, 0, 0.3); 
        border: 1px solid #444; 
        color: white; 
        border-radius: 8px; 
        box-sizing: border-box;
        font-family: inherit;
        transition: 0.3s;
    }
    
    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 10px rgba(0, 209, 255, 0.2);
    }
    
    /* Style spécifique pour le select */
    select option { background: #0b0f14; color: white; }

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
    <div class="logo">Admin > Ajout Cours</div>
    <div>
        <a href="manage_courses.php" class="nav-btn">Cancel / Liste</a>
        <a href="admin.php" class="nav-btn">Dashboard</a>
    </div>
  </header>

  <main class="container">
    <h1>📚 Ajouter un nouveau cours</h1>
    
    <div class="form-box">
      <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>
      
      <form method="POST">
        <label>Titre du cours</label>
        <input type="text" name="title" required placeholder="Ex: Introduction à la Cybersécurité">
        
        <label>Niveau (Important pour le Quiz)</label>
        <select name="level">
          <option value="Débutant">Débutant</option>
          <option value="Intermédiaire">Intermédiaire</option>
          <!-- Correction ici : 'Expert' au lieu de 'Avancé' pour correspondre au Quiz -->
          <option value="Expert">Expert</option> 
        </select>
        
        <label>Lien du cours (YouTube ou URL externe)</label>
        <input type="text" name="link" required placeholder="https://youtube.com/...">
        
        <label>Description</label>
        <textarea name="desc" rows="5" required placeholder="Résumé de ce que l'étudiant va apprendre..."></textarea>
        
        <button type="submit">Enregistrer le cours</button>
      </form>
    </div>
  </main>
</body>
</html>