<?php
session_start();
require_once("../a_config/database.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

// stats
$nb_clients = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
$nb_articles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$cmd_en_attente = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en attente'")->fetchColumn();
$cmd_en_cours = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en cours'")->fetchColumn();
$cmd_livree = $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='livrée'")->fetchColumn();
$nb_factures = $pdo->query("SELECT COUNT(*) FROM factures")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin - SmartShop</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg, #f6effa, #e8d8f0);
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar-custom{
    background:#D8BFD8;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
}

.navbar-custom .container-fluid{
    display:flex;
    align-items:center;
}

.navbar-custom .navbar-brand{
    color:#3b2f4a;
    font-weight:800;
}

.navbar-custom .mx-auto{
    display:flex;
    gap:18px;
    justify-content:center;
    flex:1;
}

.navbar-custom a{
    color:#3b2f4a;
    font-weight:600;
    text-decoration:none;
}

.navbar-custom a:hover{
    text-shadow:0 0 5px white;
}

/* Logout button */
.navbar-custom .logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
}

/* Title */
.app-title{
    font-size:2.5rem;
    font-weight:800;
    color:#4b2c5e;
    text-shadow:2px 2px 6px rgba(0,0,0,.3);
    margin-top:20px;
}

/* Stat Cards */
.stats{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    margin-top:20px;
}

.stat-card{
    background:white;
    padding:25px;
    flex:1 1 250px;
    border-radius:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    transition:.4s;
    text-align:center;
}

.stat-card:hover{
    transform: translateY(-10px) scale(1.02);
}

.stat-card h3{
    color:#4b2c5e;
    font-weight:800;
}

.stat-card p{
    font-size:1.6rem;
    font-weight:bold;
    margin-top:10px;
}

.stat-card .small{
    font-size:1rem;
    font-weight:600;
    color:#6b4a7a;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">🛒 SmartShop</span>

        <!-- Center links -->
        <div class="mx-auto">
            <a href="dashboard.php">Dashboard</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../articles/index.php">Articles</a>
            <a href="../commandes/index.php">Commandes</a>
            <a href="../factures/index.php">Factures</a>
            <a href="../historique/index.php">Historique</a>
        </div>

        <a href="logout.php" class="logout ms-auto">Déconnexion</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">
    <h1 class="app-title">Dashboard</h1>
    <p>Connecté en tant que <strong><?= $_SESSION['admin_email'] ?></strong></p>

    <div class="stats">
        <div class="stat-card">
            <h3>Clients</h3>
            <p><?= $nb_clients ?></p>
            <p class="small">Nombre total des clients</p>
        </div>

        <div class="stat-card">
            <h3>Articles</h3>
            <p><?= $nb_articles ?></p>
            <p class="small">Produits disponibles</p>
        </div>

        <div class="stat-card">
            <h3>Commandes</h3>
            
            <p class="small"><?= $cmd_en_attente ?>    En attente</p>
            <p class="small"><?= $cmd_en_cours ?>    En cours</p>
            <p class="small"><?= $cmd_livree ?>    Livrée</p>
        </div>

        <div class="stat-card">
            <h3>Factures</h3>
            <p><?= $nb_factures ?></p>
            <p class="small">Total factures</p>
        </div>
    </div>
</div>

</body>
</html>
