<?php
session_start();
require_once("../a_config/database.php");



/*    procedure pour stocke les article de stock <5  */

$pdo->query("CALL sp_alert_stock()"); 
$stmt->closeCursor();



/* ----------------------------
   1.Statistiques
---------------------------- */
$total_commandes = $pdo->query("SELECT fn_total_commandes()")->fetchColumn();
$moyenne_panier  = $pdo->query("SELECT fn_moyenne_panier()")->fetchColumn();

/* ----------------------------
   2. Filtre statut
---------------------------- */
$statut = $_GET['statut'] ?? 'tous';

/* ----------------------------
   3.Récupération commandes
---------------------------- */
if($statut === 'tous'){
    $stmt = $pdo->query("
        SELECT c.id_commande, c.date_commande, c.total, c.statut, cl.nom
        FROM commandes c
        JOIN clients cl ON cl.id_client = c.id_client
        ORDER BY c.date_commande DESC
    ");
} else {
    $stmt = $pdo->prepare("
        SELECT c.id_commande, c.date_commande, c.total, c.statut, cl.nom
        FROM commandes c
        JOIN clients cl ON cl.id_client = c.id_client
        WHERE c.statut = ?
        ORDER BY c.date_commande DESC
    ");
    $stmt->execute([$statut]);
}

$commandes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>SmartShop - Historique</title>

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

.navbar-custom .logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
}

/* Card stats */
.cards{
    display:flex;
    gap:20px;
    margin-top:20px;
}

.card-stat{
    flex:1;
    background:white;
    border-radius:20px;
    padding:20px;
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

.card-stat p{
    color:#6b3d6f;
    font-weight:700;
}

.card-stat h2{
    color:#3b2f4a;
    font-weight:800;
}

/* Main card */
.main-card{
    background:white;
    border-radius:25px;
    padding:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    margin-top:25px;
}

.table-title{
    color:#4b2c5e;
    font-weight:800;
    text-shadow:2px 2px 6px rgba(0,0,0,.2);
}

.select-filter{
    width: 250px;
}

/* Table */
.table-custom th{
    background:#D8BFD8;
    color:#3b2f4a;
    font-weight:700;
}

.table-custom td{
    color:#3b2f4a;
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
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../articles/index.php">Articles</a>
            <a href="../commandes/index.php">Commandes</a>
            <a href="../factures/index.php">Factures</a>
            <a href="../historique/index.php">Historique</a>
        </div>

        <a href="../admin/logout.php" class="logout ms-auto">Déconnexion</a>
    </div>
</nav>

<div class="container">

<h1 class="mt-4">Historique des commandes</h1>

<!-- 4. Cartes statistiques -->
<div class="cards">
    <div class="card-stat">
        <p>Moyenne du panier</p>
        <h2><?= $moyenne_panier ?> DH</h2>
    </div>

    <div class="card-stat">
        <p>Total des commandes</p>
        <h2><?= $total_commandes ?></h2>
    </div>
</div>

<!-- 5. Filtre -->
<div class="main-card">
    <form method="get" class="mb-3">
        <label class="form-label">Filtrer par statut :</label><br>
        <select name="statut" class="form-select select-filter" onchange="this.form.submit()">
            <option value="tous" <?= $statut=='tous'?'selected':'' ?>>Afficher tous</option>
            <option value="en attente" <?= $statut=='en attente'?'selected':'' ?>>En attente</option>
            <option value="en cours" <?= $statut=='en cours'?'selected':'' ?>>En cours</option>
            <option value="livrée" <?= $statut=='livrée'?'selected':'' ?>>Livrée</option>
        </select>
    </form>

    <!-- 6. Titre dynamique -->
    <h3 class="table-title">
    <?php
    echo ($statut === 'tous') 
        ? "Toutes les commandes"
        : "Commandes : " . ucfirst($statut);
    ?>
    </h3>

    <!-- 7.Tableau -->
    <div class="table-responsive">
        <table class="table table-bordered table-custom">
        <thead>
        <tr>
            <th>N°</th>
            <th>Client</th>
            <th>Date</th>
            <th>Total (DH)</th>
            <th>Statut</th>
        </tr>
        </thead>
        <tbody>
        <?php if(count($commandes) > 0): ?>
            <?php foreach($commandes as $c): ?>
            <tr>
                <td><?= $c['id_commande'] ?></td>
                <td><?= $c['nom'] ?></td>
                <td><?= $c['date_commande'] ?></td>
                <td><?= $c['total'] ?></td>
                <td><?= $c['statut'] ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Aucune commande trouvée</td>
            </tr>
        <?php endif; ?>
        </tbody>
        </table>
    </div>
</div>

</div>
</body>
</html>
