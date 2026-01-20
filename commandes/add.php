<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

/* AJAX prix */
if(isset($_GET['ajax']) && $_GET['ajax']=='prix'){
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("SELECT prix FROM articles WHERE id_article=?");
    $stmt->execute([$id]);
    echo $stmt->fetchColumn() ?: 0;
    exit;
}

$clients  = $pdo->query("SELECT * FROM clients ORDER BY nom")->fetchAll();
$articles = $pdo->query("SELECT * FROM articles ORDER BY nom")->fetchAll();

$error = "";

$article_ids = $_POST['article_id'] ?? [];
$quantites   = $_POST['quantite'] ?? [];
$prix_list   = $_POST['prix'] ?? [];

$total_general = 0;
foreach($article_ids as $i => $aid){
    $q = (int)($quantites[$i] ?? 0);
    $p = (float)($prix_list[$i] ?? 0);
    $total_general += $q * $p;
}

if(isset($_POST['add_commande'])){
    $id_client = $_POST['id_client'] ?? null;
    $statut    = $_POST['statut'] ?? 'en attente';

    if(!$id_client){
        $error = "Client obligatoire";
    } else {
        try {
            $stmt = $pdo->prepare("CALL sp_add_commande(?,?)");
            $stmt->execute([$id_client,$statut]);
            $id_commande = $stmt->fetch(PDO::FETCH_ASSOC)['id_commande'];
            $stmt->closeCursor();

            foreach($article_ids as $i => $aid){
                $q = (int)($quantites[$i] ?? 0);
                if($aid && $q>0){
                    $stmt = $pdo->prepare("CALL sp_add_commande_detail(?,?,?)");
                    $stmt->execute([$id_commande,$aid,$q]);
                    $stmt->closeCursor();
                }
            }

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
           
            $error = $e->getMessage();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>SmartShop - Nouvelle commande</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
    margin-right:15px;
}
.navbar-custom .logout{
    background:#800080;
    color:white;
    padding:6px 14px;
    border-radius:8px;
}

/* Card */
.form-card{
    background:white;
    border-radius:25px;
    box-shadow:0 25px 50px rgba(0,0,0,.25);
    padding:30px;
}

/* Titles */
.page-title{
    color:#4b2c5e;
    font-weight:800;
    text-shadow:2px 2px 6px rgba(0,0,0,.2);
}

/* Buttons */
.btn-main{
    background:#800080;
    color:white;
    border:none;
    font-weight:600;
}
.btn-main:hover{
    background:#660066;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold fs-4">🛒 SmartShop</span>
        <div class="mx-auto">
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../clients/index.php">Clients</a>
            <a href="../articles/index.php">Articles</a>
            <a href="../commandes/index.php">Commandes</a>
            <a href="../factures/index.php">Factures</a>
            <a href="../historique/index.php">Historique</a>
        </div>
        <a href="../admin/logout.php" class="logout">Déconnexion</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container my-5">
    <div class="form-card">

        <h2 class="page-title mb-4">➕ Nouvelle commande</h2>

        <?php if($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">

            <!-- Client -->
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Client</label>
                    <select name="id_client" class="form-select" required>
                        <option value="">-- choisir client --</option>
                        <?php foreach($clients as $c): ?>
                        <option value="<?= $c['id_client'] ?>" <?= (($_POST['id_client']??'')==$c['id_client'])?'selected':'' ?>>
                            <?= $c['nom']." ".$c['prenom'] ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Statut</label>
                    <select name="statut" class="form-select">
                        <option>en attente</option>
                        <option>en cours</option>
                        <option>livrée</option>
                    </select>
                </div>
            </div>

            <!-- Articles -->
            <h4 class="mt-4 mb-3">🧾 Articles</h4>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Article</th>
                            <th width="120">Quantité</th>
                            <th width="120">Prix</th>
                            <th width="120">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $lines = max(count($article_ids),1);
                    for($i=0;$i<$lines;$i++):
                        $aid = $article_ids[$i] ?? '';
                        $q   = $quantites[$i] ?? 1;
                        $p   = $prix_list[$i] ?? 0;
                    ?>
                    <tr>
                        <td>
                            <select name="article_id[]" class="form-select">
                                <option value="">-- choisir --</option>
                                <?php foreach($articles as $a): ?>
                                <option value="<?= $a['id_article'] ?>" <?= ($a['id_article']==$aid)?'selected':'' ?>>
                                    <?= $a['nom'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td><input type="number" name="quantite[]" value="<?= $q ?>" min="1" class="form-control"></td>
                        <td><input type="number" name="prix[]" value="<?= $p ?>" class="form-control" readonly></td>
                        <td class="fw-bold"><?= $q*$p ?> DH</td>
                    </tr>
                    <?php endfor; ?>
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="fw-bold fs-5">
                    Total général : <?= $total_general ?> DH
                </div>
                <div>
                    <button name="recalculer" class="btn btn-outline-secondary me-2">Recalculer</button>
                    <button name="add_commande" class="btn btn-main">Créer commande</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
document.addEventListener("change",function(e){
    if(e.target.name==="article_id[]"){
        let row = e.target.closest("tr");
        let prixInput = row.querySelector("input[name='prix[]']");
        fetch("?ajax=prix&id="+e.target.value)
        .then(r=>r.text())
        .then(p=>prixInput.value=p);
    }
});
</script>

</body>
</html>
