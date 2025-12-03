<?php
// DOIT être la toute première instruction du fichier
session_start();

// Configuration de la connexion BDD Users
$servername = "localhost";
$username_db = "root";
$password_db = "";
$dbname = "cybersecurity_users";

$pdo = null;
$error = null;

// Tentative de connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la DB n'existe pas, ou autre erreur de connexion
    if ($e->getCode() == '1049') { 
        $db_error = "Base de données non trouvée.";
    } else {
        $db_error = "Erreur de connexion à la base de données.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // ===============================================
    // 1. VÉRIFICATION ADMIN (Identifiants en clair)
    // ===============================================
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['user_id'] = 'admin_001';
        $_SESSION['username'] = 'Admin';
        $_SESSION['role'] = 'admin';
        
        // Redirection vers le tableau de bord admin
        header("Location: admin.php"); 
        exit;
    }

    // ===============================================
    // 2. VÉRIFICATION UTILISATEUR (BDD)
    // ===============================================
    if (isset($pdo)) { // Continuer seulement si la DB est connectée
        try {
            // Requête pour trouver l'utilisateur par nom d'utilisateur ou email
            $stmt = $pdo->prepare("SELECT id, username, password, level FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // ATTENTION: Comparaison du mot de passe en texte clair (NON SÉCURISÉ)
            if ($user && $password === $user['password']) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['level'] = $user['level'] ?? null; // Récupère le niveau ou NULL
                $_SESSION['role'] = 'user'; 

                // LOGIQUE DE REDIRECTION
                $redirect_page = empty($user['level']) ? "quiz_niveau.php" : "courscatalogue.html";
                
                // Redirection
                header("Location: " . $redirect_page); 
                exit;
            } else {
                $error = "Identifiants incorrects.";
            }

        } catch (PDOException $e) {
            $error = "Erreur lors de la vérification de l'utilisateur.";
        }
    } else {
        $error = $db_error . " Connexion utilisateur impossible.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - CyberSecure Academy</title>
<style>
    body {
        margin: 0;
        font-family: Arial, Helvetica, sans-serif;
        background-image: url('img.gif');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: #fff;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    header {
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        backdrop-filter: blur(10px);
    }
    .logo {
        font-size: 22px;
        font-weight: bold;
        color: #00d1ff;
    }
    nav a {
        color: white;
        text-decoration: none;
        margin-left: 15px;
        padding: 8px 15px;
        border: 1px solid #00d1ff;
        border-radius: 5px;
        transition: 0.3s;
    }
    nav a:hover {
        background: #00d1ff;
        color: #000;
    }

    .login-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex: 1;
        padding: 40px 20px;
    }

    .form-box { 
        width: 400px;
        padding: 40px;
        border-radius: 15px;
        background: rgba(0, 0, 0, 0.8);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
        color: #00d1ff;
        text-shadow: 0 2px 10px rgba(0, 209, 255, 0.3);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        color: #00d1ff;
        font-weight: bold;
    }

    .input-container {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-container input {
        width: 100%;
        padding: 14px 15px; /* Rétabli pour ne pas masquer le toggle */
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 8px;
        color: white;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .input-container input:focus {
        outline: none;
        border-color: #00d1ff;
        box-shadow: 0 0 10px rgba(0, 209, 255, 0.3);
        background: rgba(255, 255, 255, 0.15);
    }
    .toggle-password {
        position: absolute;
        right: 15px;
        background: none;
        border: none;
        color: #00d1ff;
        cursor: pointer;
        font-size: 18px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.3s ease;
    }

    .toggle-password:hover {
        color: #00b8e6;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        margin: 25px 0;
        font-size: 14px;
        color: #e6eef6;
    }

    .checkbox-container input {
        margin-right: 10px;
        transform: scale(1.2);
    }

    .forgot-password {
        text-align: right;
        margin-bottom: 25px;
    }

    .forgot-password a {
        color: #00d1ff;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s ease;
    }

    .forgot-password a:hover {
        color: #00b8e6;
        text-decoration: underline;
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        background: #00d1ff;
        color: #000;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid #00d1ff;
    }

    .login-btn:hover {
        background: transparent;
        color: #00d1ff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 209, 255, 0.3);
    }

    .register-link {
        text-align: center;
        margin-top: 25px;
        font-size: 14px;
        color: #e6eef6;
    }

    .register-link a {
        color: #00d1ff;
        text-decoration: none;
        font-weight: bold;
        margin-left: 5px;
        transition: color 0.3s ease;
    }

    .register-link a:hover {
        color: #00b8e6;
        text-decoration: underline;
    }

    .message {
        margin-top: 20px;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-size: 14px;
        border: 1px solid transparent;
    }

    .success {
        background: rgba(46, 213, 115, 0.2);
        color: #2ed573;
        border-color: #2ed573;
    }

    .error {
        background: rgba(255, 71, 87, 0.2);
        color: #ff4757;
        border-color: #ff4757;
    }

    @media (max-width: 768px) {
        .form-box {
            width: 90%;
            padding: 30px 20px;
            margin: 20px;
        }
        
        header {
            flex-direction: column;
            gap: 15px;
        }
        
        nav {
            display: flex;
            gap: 10px;
        }
        
        nav a {
            margin-left: 0;
        }
    }
</style>
</head>
<body>
    <header>
        <div class="logo">CyberSecure Academy</div>
        <nav>
            <a href="index.html">Accueil</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <div class="login-container">
        <div class="form-box">
            <h2>Connexion</h2>
            
            <?php 
            // Affiche l'erreur si elle est définie
            if(isset($error)) echo '<div class="message error">' . htmlspecialchars($error) . '</div>'; 
            ?>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur ou Email</label>
                    <div class="input-container">
                        <input type="text" id="username" name="username" placeholder="Entrez votre nom d'utilisateur ou email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">👁</button>
                    </div>
                </div>
                
                <div class="checkbox-container">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Se souvenir de moi</label>
                </div>
                
                <div class="forgot-password">
                    <a href="#">Mot de passe oublié ?</a>
                </div>
                
                <button type="submit" class="login-btn">Se connecter</button>
            </form>
            
            <div class="register-link">
                Pas de compte ? <a href="register.php">S'inscrire</a>
            </div>
        </div>
    </div>

    <script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const toggleButton = document.querySelector('.toggle-password');
        
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleButton.textContent = "🔒";
        } else {
            passwordInput.type = "password";
            toggleButton.textContent = "👁";
        }
    }

    // Ajouter des placeholders dynamiques
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.background = 'rgba(255, 255, 255, 0.15)';
            });
            input.addEventListener('blur', function() {
                this.style.background = 'rgba(255, 255, 255, 0.1)';
            });
        });
    });
    </script>
</body>
</html>