<?php 
session_start(); 
require_once 'config/connexion.php'; 
 

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { 
    header('Location: connexion.php'); 
    exit;
    };
 

$email = trim($_POST['email']        ?? ''); 
$mdp   = trim($_POST['mot_de_passe'] ?? ''); 
 

if (empty($email) || empty($mdp)) { 
    $_SESSION['erreur_connexion'] = "Veuillez remplir tous les champs."; 
    header('Location: connexion.php'); 
    exit; 
} 
 

$stmt = $pdo->prepare( 
    "SELECT id, prenom, nom, email, mot_de_passe, tentatives_connexion
     FROM utilisateur
     WHERE email = :email 
     LIMIT 1" 
); 
$stmt->execute([':email' => $email]); 
$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC); 

if ($utilisateur && $utilisateur['tentatives_connexion'] >= 5) {
    $_SESSION['erreur_connexion'] = "Compte bloqué après 5 tentatives.";
    header('Location: connexion.php');
    exit;
};
 
 
 
$hash_test = $utilisateur ? $utilisateur['mot_de_passe'] : ''; 
$mdp_correct = password_verify($mdp, $hash_test); 
if (
    !$utilisateur ||
    $utilisateur['tentatives_connexion'] >= 5 ||
    !$mdp_correct
) {
    if ($utilisateur && $utilisateur['tentatives_connexion'] >= 5) {

    $_SESSION['erreur_connexion'] =
        "Compte bloqué après 5 tentatives.";

    header('Location: connexion.php');
    exit;
    }
  
    if ($utilisateur) {
    $nouvelle_tentative = $utilisateur['tentatives_connexion'] + 1;

    $update = $pdo->prepare("
        UPDATE utilisateur
        SET tentatives_connexion = :tentatives
        WHERE id = :id"
    );

    $update->execute([
        ':tentatives' => $nouvelle_tentative,
        ':id' => $utilisateur['id']
    ]);
    }
    $_SESSION['erreur_connexion']      = "Email ou mot de passe incorrect."; 
    $_SESSION['old_email_connexion']   = $email; 
    header('Location: connexion.php'); 
    exit; 
    }
 

$reset = $pdo->prepare("
    UPDATE utilisateur
    SET tentatives_connexion = 0
    WHERE id = :id"
    );

$reset->execute([
    ':id' => $utilisateur['id']
]);
session_regenerate_id(true); 
 

$_SESSION['utilisateur_id']     = $utilisateur['id']; 
$_SESSION['utilisateur_prenom'] = $utilisateur['prenom']; 
$_SESSION['utilisateur_email']  = $utilisateur['email']; 
$_SESSION['date_inscription']  = $utilisateur['date_inscription']; 

header('Location: accueil.php'); 
exit; 