<?php 
session_start(); 
require_once 'config/connexion.php'; 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header('Location: inscription.php'); 
    exit; 
} 
 

$prenom      = trim($_POST['prenom']      ?? ''); 
$nom         = trim($_POST['nom'] ?? '');
$email       = trim($_POST['email']       ?? ''); 
$mdp         = trim($_POST['mot_de_passe']?? ''); 
$mdp_confirm = trim($_POST['confirmer_mdp']?? ''); 
 

if (empty($prenom) || empty($nom) || empty($email) || empty($mdp) || empty($mdp_confirm)) { 
    $_SESSION['erreur_inscription'] = "Tous les champs sont obligatoires."; 
    $_SESSION['old_prenom'] = $prenom; 
    $_SESSION['old_nom'] = $nom;
    $_SESSION['old_email']  = $email; 
    header('Location: inscription.php'); 
    exit; 
} 
  
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
    $_SESSION['erreur_inscription'] = "L'adresse email n'est pas valide."; 
    $_SESSION['old_prenom'] = $prenom; 
    $_SESSION['old_nom'] = $nom;
    header('Location: inscription.php'); 
    exit; 
} 
 

if (strlen($prenom) < 2 || strlen($prenom) > 100) { 
    $_SESSION['erreur_inscription'] = "Le prenom doit avoir entre 2 et 100 caracteres."; 
    $_SESSION['old_nom'] = $nom;
    $_SESSION['old_email'] = $email; 
    header('Location: inscription.php'); 
    exit; 
} 
 

if (strlen($mdp) < 8) { 
    $_SESSION['erreur_inscription'] = "Le mot de passe doit avoir au moins 8 caracteres."; 
    $_SESSION['old_prenom'] = $prenom; 
    $_SESSION['old_nom'] = $nom;
    $_SESSION['old_email']  = $email; 
    header('Location: inscription.php'); 
    exit; 
} 

if ($mdp !== $mdp_confirm) { 
    $_SESSION['erreur_inscription'] = "Les mots de passe ne correspondent pas."; 
    $_SESSION['old_prenom'] = $prenom; 
    $_SESSION['old_nom'] = $nom;
    $_SESSION['old_email']  = $email; 
    header('Location: inscription.php'); 
    exit; 
} 

$stmt = $pdo->prepare("SELECT id FROM utilisateur WHERE email = :email LIMIT 1"); 
$stmt->execute([':email' => $email]); 
$utilisateur_existant = $stmt->fetch(); 
 
if ($utilisateur_existant) { 
    $_SESSION['erreur_inscription'] = "Cette adresse email est deja utilisee."; 
    $_SESSION['old_prenom'] = $prenom; 
    $_SESSION['old_nom'] = $nom;
    header('Location: inscription.php'); 
    exit; 
} 
 
 
$mdp_hache = password_hash($mdp, PASSWORD_DEFAULT); 
 

$stmt = $pdo->prepare( 
    "INSERT INTO utilisateur (prenom, nom, email, mot_de_passe, date_inscription) 
     VALUES (:prenom, :nom, :email, :mdp, NOW())" 
); 
 
$resultat = $stmt->execute([ 
    ':prenom' => htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8'),
    ':nom' => htmlspecialchars($nom, ENT_QUOTES, 'UTF-8'), 
    ':email'  => $email, 
    ':mdp'    => $mdp_hache, 

]); 
 

if ($resultat) { 
   
    $_SESSION['succes_inscription'] = "Compte cree avec succes ! Connectez-vous maintenant."; 
    header('Location: connexion.php'); 
} else { 

    $_SESSION['erreur_inscription'] = "Une erreur est survenue. Veuillez reessayer."; 
    header('Location: inscription.php'); 
} 
exit;