<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - CyberSecure Academy</title>
<style>
    /* VOTRE CSS (Je le garde tel quel car il est très bien) */
    body { margin: 0; font-family: Arial, Helvetica, sans-serif; background-image: url('img.gif'); background-size: cover; background-position: center; background-attachment: fixed; color: #fff; min-height: 100vh; display: flex; flex-direction: column; }
    header { background: rgba(0, 0, 0, 0.7); color: #fff; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; backdrop-filter: blur(10px); }
    .logo { font-size: 22px; font-weight: bold; color: #00d1ff; }
    nav a { color: white; text-decoration: none; margin-left: 15px; padding: 8px 15px; border: 1px solid #00d1ff; border-radius: 5px; transition: 0.3s; }
    nav a:hover { background: #00d1ff; color: #000; }
    .register-container { display: flex; justify-content: center; align-items: center; flex: 1; padding: 40px 20px; }
    .form-box { width: 400px; padding: 40px; border-radius: 15px; background: rgba(0, 0, 0, 0.8); box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
    h2 { text-align: center; margin-bottom: 30px; font-size: 28px; color: #00d1ff; text-shadow: 0 2px 10px rgba(0, 209, 255, 0.3); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-size: 14px; color: #00d1ff; font-weight: bold; }
    .input-container { position: relative; display: flex; align-items: center; }
    .input-container input { width: 100%; padding: 14px 45px 14px 15px; background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; color: white; font-size: 16px; transition: all 0.3s ease; }
    .input-container input:focus { outline: none; border-color: #00d1ff; box-shadow: 0 0 10px rgba(0, 209, 255, 0.3); background: rgba(255, 255, 255, 0.15); }
    .input-container input::placeholder { color: rgba(255, 255, 255, 0.6); }
    .toggle-password { position: absolute; right: 15px; background: none; border: none; color: #00d1ff; cursor: pointer; font-size: 18px; padding: 0; display: flex; align-items: center; justify-content: center; transition: color 0.3s ease; }
    .toggle-password:hover { color: #00b8e6; }
    .register-btn { width: 100%; padding: 14px; background: #00d1ff; color: #000; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: all 0.3s ease; border: 2px solid #00d1ff; margin-top: 10px; }
    .register-btn:hover { background: transparent; color: #00d1ff; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0, 209, 255, 0.3); }
    .login-link { text-align: center; margin-top: 25px; font-size: 14px; color: #e6eef6; }
    .login-link a { color: #00d1ff; text-decoration: none; font-weight: bold; margin-left: 5px; transition: color 0.3s ease; }
    .login-link a:hover { color: #00b8e6; text-decoration: underline; }
    .message { margin-top: 20px; padding: 15px; border-radius: 8px; text-align: center; font-size: 14px; border: 1px solid transparent; }
    .success { background: rgba(46, 213, 115, 0.2); color: #2ed573; border-color: #2ed573; }
    .error { background: rgba(255, 71, 87, 0.2); color: #ff4757; border-color: #ff4757; }
    @media (max-width: 768px) { .form-box { width: 90%; padding: 30px 20px; margin: 20px; } header { flex-direction: column; gap: 15px; } nav { display: flex; gap: 10px; } nav a { margin-left: 0; } }
</style>
</head>
<body>
    <header>
        <div class="logo">CyberSecure Academy</div>
        <nav>
            <a href="index.html">Accueil</a>
            <a href="login.php">Login</a>
        </nav>
    </header>

    <div class="register-container">
        <div class="form-box">
            <h2>Inscription</h2>
            
            <form action="" method="POST">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <div class="input-container">
                        <input type="text" id="username" name="username" placeholder="Entrez votre nom d'utilisateur" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-container">
                        <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <div class="input-container">
                        <input type="password" id="password" name="password" placeholder="Créez votre mot de passe" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">👁</button>
                    </div>
                </div>
                
                <button type="submit" class="register-btn">Créer un compte</button>
            </form>
            
            <div class="login-link">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </div>
            
            <?php
            // Connexion à la base de données
            $servername = "localhost";
            $username_db = "root";
            $password_db = "";
            $dbname = "cybersecurity_users"; 

            // Traitement du formulaire
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $username = $_POST['username'];
                $email = $_POST['email'];
                $password = $_POST['password']; 
                
                if (!empty($username) && !empty($email) && !empty($password)) {
                    try {
                        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username_db, $password_db);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                        
                        // Vérifier si l'utilisateur existe déjà
                        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                        $check_stmt->execute([$username, $email]);
                        
                        if ($check_stmt->rowCount() > 0) {
                            echo '<div class="message error">Ce nom d\'utilisateur ou email existe déjà.</div>';
                        } else {
                            // Insertion
                            $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                            $insert_stmt->execute([$username, $email, $password]); 
                            
                            echo '<div class="message success">Compte créé ! Redirection vers la connexion...</div>';
                            
                            // CORRECTION : Redirection vers LOGIN.PHP (pas testn1.php)
                            echo '<script>
                                setTimeout(function() {
                                    window.location.href = "login.php";
                                }, 2000);
                            </script>';
                        }
                        
                    } catch(PDOException $e) {
                        echo '<div class="message error">Erreur de base de données : ' . $e->getMessage() . '</div>';
                    }
                    $conn = null;
                } else {
                    echo '<div class="message error">Veuillez remplir tous les champs.</div>';
                }
            }
            ?>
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

    // Effet de focus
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