<?php
require_once("../a_config/database.php");

if(!isset($_GET['id'])){
    die("Facture introuvable");
}

$id_facture = (int)$_GET['id'];

$sql = "
SELECT f.id_facture, f.date_facture, f.montant,
       c.id_commande, c.date_commande,
       cl.nom AS client
FROM factures f
JOIN commandes c ON c.id_commande = f.id_commande
JOIN clients cl ON cl.id_client = c.id_client
WHERE f.id_facture = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_facture]);
$facture = $stmt->fetch();

if(!$facture){
    die("Facture non trouvée");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Facture <?= $facture['id_facture'] ?></title>

<!-- Bootstrap -->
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

.navbar-custom a{
    color:#3b2f4a;
    font-weight:600;
    text-decoration:none;
    margin:0 10px;
}

.navbar-custom a:hover{
    text-shadow:0 0 5px white;
}

.logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
}

/* Card */
.facture-card{
    background:white;
    border-radius:25px;
    padding:30px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    margin-top:40px;
}

.facture-title{
    color:#4b2c5e;
    font-weight:800;
    text-shadow:2px 2px 6px rgba(0,0,0,.2);
}

.facture-info p{
    font-size:18px;
    color:#3b2f4a;
}

.total{
    background:#D8BFD8;
    padding:15px;
    border-radius:15px;
    font-size:22px;
    font-weight:800;
    color:#3b2f4a;
    text-align:center;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-custom px-4 py-3">
    <span class="fw-bold fs-4">🛒 SmartShop</span>

    <div class="mx-auto">
        <a href="../admin/dashboard.php">Dashboard</a>
        <a href="../clients/index.php">Clients</a>
        <a href="../articles/index.php">Articles</a>
        <a href="../commandes/index.php">Commandes</a>
        <a href="../factures/index.php">Factures</a>
        <a href="../historique/index.php">Historique</a>
    </div>

    <a href="../admin/logout.php" class="logout">Déconnexion</a>
</nav>

<!-- CONTENT -->
<div class="container">
    <div class="facture-card">

        <h2 class="facture-title mb-4">🧾 Facture N° <?= $facture['id_facture'] ?></h2>

        <div class="facture-info mb-4">
            <p><strong>Client :</strong> <?= $facture['client'] ?></p>
            <p><strong>Commande :</strong> <?= $facture['id_commande'] ?></p>
            <p><strong>Date facture :</strong> <?= $facture['date_facture'] ?></p>
            <p><strong>Date commande :</strong> <?= $facture['date_commande'] ?></p>
        </div>

        <div class="total">
            💰 Total à payer : <?= $facture['montant'] ?> DH
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary">⬅ Retour</a>
        </div>

    </div>
</div>

</body>
</html>
