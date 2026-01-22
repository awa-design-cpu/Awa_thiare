<?php
session_start();
$nb_produits = 2;     
$nb_categories = 3;   
$nb_utilisateurs = 4; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Tableau de bord Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1e1f26, #23252e);
    margin: 0;
    padding: 0;
    color: #f1f1f1;
}

.header-bg {
    background: linear-gradient(90deg, #1e1f26, #2a2c36);
    text-align: center;
    padding: 28px 0;
    border-bottom: 1px solid #333544;
}

.header-bg h2 {
    font-size: 28px;
    letter-spacing: 1.5px;
    margin: 0;
    color: #f39c12;
}
.dashboard-links {
    display: flex;
    justify-content: center;
    gap: 32px;
    flex-wrap: wrap;
    margin: 60px 0;
}
.link-box {
    width: 220px;
    height: 220px;
    background: linear-gradient(145deg, #2a2c36, #242630);
    border-radius: 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-decoration: none;
    padding: 18px;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.35);
    transition: all 0.4s ease;
}
.link-box::before {
    content: "";
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at top, rgba(255,255,255,0.08), transparent 60%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.link-box:hover::before {
    opacity: 1;
}.link-box:hover {
    transform: translateY(-10px) scale(1.04);
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
}

.link-box h3 {
    font-size: 22px;
    margin-bottom: 8px;
    color: #ffffff;
}
.link-box a.main-link {
    position: relative;
    z-index: 1;
}
.link-box p {
    font-size: 16px;
    color: #b5b7c4;
    margin-bottom: 18px;
}
.main-link {
    padding: 12px 26px;
    border-radius: 30px;
    font-weight: 700;
    text-decoration: none;
    color: #1e1f26;
    background-color: #f39c12;
    transition: all 0.3s ease;
}

.main-link:hover {
    background-color: #e67e22;
    transform: scale(1.12);
    box-shadow: 0 0 18px rgba(243, 156, 18, 0.8);
}
.logout-btn {
    display: block;
    width: 220px;
    margin: 50px auto;
    padding: 14px 0;
    background-color: #e74c3c;
    color: white;
    font-weight: bold;
    border-radius: 30px;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.logout-btn:hover {
    background-color: #c0392b;
    transform: translateY(-4px) scale(1.05);
}
footer {
    text-align: center;
    padding: 18px 0;
    color: #9a9cb0;
    font-size: 14px;
    border-top: 1px solid #333544;
}
@media (max-width: 600px) {
    .link-box {
        width: 90%;
        height: auto;
    }
}
</style>

</style>
</head>
<body>

<div class="header-bg">
    <h2>Interface Admin</h2>
</div>

<div class="dashboard-links">
    <div class="link-box">
        <h3>Produit</h3>
        <p><?= $nb_produits ?> produits</p>
        <a href="liste_produit.php" class="main-link">Voir Produit</a>
    </div>
    <div class="link-box">
        <h3>Catégorie</h3>
        <p><?= $nb_categories ?> catégories</p>
        <a href="ajout_categorie.php" class="main-link">Créer</a>
    </div>
    <div class="link-box">
        <h3>Utilisateur</h3>
        <p><?= $nb_utilisateurs ?> utilisateurs</p>
        <a href="liste_user.php" class="main-link">Users</a>
    </div>

</div>
<div class="container my-4">
    <?php include "liste_user.php"; ?>
</div>
<a href="" class="logout-btn">Déconnexion</a>

<footer>
    ©️ 2026 Mon Application - Tous droits réservés
</footer>

</body>
</html>