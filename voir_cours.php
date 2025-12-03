<?php
session_start();

// 1. SÉCURITÉ : Vérifier si l'utilisateur est connecté
// Si l'utilisateur n'est pas connecté, on le renvoie au login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 2. CONNEXION À LA BASE DE DONNÉES (cybersecurity_admin)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cybersecurity_admin";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. RÉCUPÉRATION DU COURS VIA L'ID
    if (isset($_GET['id']) && !empty($_GET['id'])) {
        $id = $_GET['id'];
        
        // Requête préparée pour éviter les bugs
        $stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch();

        // Si le cours n'existe pas, retour au catalogue
        if (!$course) {
            header("Location: courscatalogue.php");
            exit;
        }

        // 4. LOGIQUE YOUTUBE (Conversion du lien)
        $video_url = $course['link'];
        $final_url = $video_url; 
        $is_youtube = false;

        // Détection si c'est un lien YouTube (format complet ou court)
        if (strpos($video_url, 'youtube.com') !== false || strpos($video_url, 'youtu.be') !== false) {
            $is_youtube = true;
            // Expression régulière pour extraire l'ID de la vidéo (ex: dQw4w9WgXcQ)
            $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
            
            if (preg_match($pattern, $video_url, $matches)) {
                // On crée le lien "embed" nécessaire pour les iframes
                $final_url = 'https://www.youtube.com/embed/' . $matches[1];
            }
        }

    } else {
        // Pas d'ID dans l'URL ? Retour au catalogue.
        header("Location: courscatalogue.php");
        exit;
    }

} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours : <?= htmlspecialchars($course['title']) ?></title>
    <style>
        /* --- STYLE CYBERPUNK / DARK --- */
        :root {
            --accent: #00d1ff;
            --dark: #0b0f14;
            --card-bg: rgba(15, 23, 32, 0.9);
            --text: #e6eef6;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-image: url('img.gif'); /* Votre image de fond */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text);
        }

        /* HEADER */
        header {
            background: rgba(0, 0, 0, 0.8);
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--accent);
            backdrop-filter: blur(5px);
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
            color: var(--accent);
        }

        .btn-back {
            text-decoration: none;
            color: var(--dark);
            background: var(--accent);
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: white;
            color: var(--dark);
        }

        /* CONTENU PRINCIPAL */
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .course-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }

        h1 {
            color: var(--accent);
            margin-top: 0;
            font-size: 28px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 15px;
        }

        .level-badge {
            display: inline-block;
            background: #333;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        p.description {
            line-height: 1.6;
            font-size: 18px;
            margin-bottom: 30px;
        }

        /* ZONE VIDÉO RESPONSIVE (16:9) */
        .video-wrapper {
            position: relative;
            padding-bottom: 56.25%; /* Ratio 16:9 */
            height: 0;
            overflow: hidden;
            border-radius: 10px;
            border: 2px solid #333;
            background: #000;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* BOUTON RESSOURCE EXTERNE (SI PAS YOUTUBE) */
        .btn-external {
            display: inline-block;
            background: transparent;
            color: var(--accent);
            border: 2px solid var(--accent);
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-external:hover {
            background: var(--accent);
            color: var(--dark);
        }

    </style>
</head>
<body>

    <header>
        <div class="logo">CyberSecure Academy</div>
        <a href="courscatalogue.php" class="btn-back">⬅ Retour au Catalogue</a>
    </header>

    <div class="container">
        <div class="course-card">
            <!-- Titre du cours -->
            <h1><?= htmlspecialchars($course['title']) ?></h1>
            
            <!-- Badge de niveau -->
            <span class="level-badge">Niveau : <?= htmlspecialchars($course['level']) ?></span>

            <!-- Lecteur Vidéo ou Lien -->
            <?php if ($is_youtube): ?>
                <div class="video-wrapper">
                    <iframe 
                        src="<?= htmlspecialchars($final_url) ?>" 
                        title="Lecteur vidéo" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
            <?php else: ?>
                <!-- Si ce n'est pas YouTube, on affiche un bouton vers le site -->
                <div style="text-align: center; padding: 20px;">
                    <p>Ce cours est une ressource externe (PDF, Article ou autre site).</p>
                    <a href="<?= htmlspecialchars($course['link']) ?>" target="_blank" class="btn-external">
                        Ouvrir la ressource 🔗
                    </a>
                </div>
            <?php endif; ?>

            <!-- Description du cours -->
            <h3 style="margin-top: 30px; color: #fff;">Description du cours :</h3>
            <p class="description">
                <?= nl2br(htmlspecialchars($course['description'])) ?>
            </p>
        </div>
    </div>

</body>
</html>