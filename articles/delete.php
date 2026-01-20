<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

$check = $pdo->prepare(
    "SELECT id_article FROM commande_details WHERE id_article = ?"
);
$check->execute([$id]);

if ($check->rowCount() > 0) {
    die("❌ Impossible de supprimer : article déjà utilisé dans une commande");
}
$stmt = $pdo->prepare("SELECT image FROM articles WHERE id_article=?");
$stmt->execute([$id]);
$article = $stmt->fetch();

if($article && $article['image']){
    unlink("../uploads/articles/".$article['image']);
}
$sql = "DELETE FROM articles WHERE id_article = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: index.php");
exit;
