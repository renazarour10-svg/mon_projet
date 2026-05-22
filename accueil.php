<?php 
session_start(); 
require_once 'config/connexion.php'; 

if (empty($_SESSION['utilisateur_id'])) { 
    header('Location: connexion.php'); 
    exit; 
} 
 

$stmt = $pdo->prepare( 
    "SELECT prenom, nom, email, date_inscription 
     FROM utilisateur
     WHERE id = :id 
     LIMIT 1" 
); 
$stmt->execute([':id' => $_SESSION['utilisateur_id']]); 
$user = $stmt->fetch(); 

if (!$user) { 
    session_destroy(); 
    header('Location: connexion.php'); 
    exit; 
} 
?> 
<!DOCTYPE html> 
<html lang="fr"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Accueil — MonSite</title> 
    <link rel="stylesheet" href="css/style.css"> 
</head> 
<body> 
 
<nav> 
    <a class="logo" href="#">MonSite</a> 
    <div> 
     
        <span style="color:#a8d8ea; margin-right:10px;"> 
            Bonjour, <?= htmlspecialchars($user['prenom']) ?> ! 
        </span> 
        <a href="profil.php">Modifer mon profil</a>
        <a href="deconnexion.php">Se deconnecter</a> 
    </div> 
</nav> 
 
<div class="welcome-box"> 
    <h1>Bienvenue sur votre espace !</h1> 

    <img 
    src="uploads/girl_profile.avif"
    alt="Photo de profil"
    class="photo-profil"
    >
 
    <div class="cbadge-email"> 
        <?= htmlspecialchars($user['email']) ?> 
    </div> 
 
    <p> 
        Bonjour <strong><?= htmlspecialchars($user['prenom']) ?></strong>, 
        vous etes connecte avec succes. Vous avez acces a toutes 
  les fonctionnalites de l'application. 
    </p> 
 
    <p style="color:#aaa; font-size:0.85rem;"> 
        Membre depuis le <?= date('d/m/Y', strtotime($user['date_inscription'])) ?> 
    </p> 
 
    <a href="deconnexion.php" class="btn" style="max-width:200px; display:inline-block;"> 
        Se deconnecter 
    </a> 
</div> 
 <?php include 'includes/footer.php'; ?>
</body> 
</html>