<?php
session_start(); // On récupère la session en cours

// On vide toutes les variables de session
$_SESSION = array();

// On détruit la session
session_destroy();

// On redirige l'utilisateur vers la page de login
header("Location: login.php");
exit;
?>