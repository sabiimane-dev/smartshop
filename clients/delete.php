<?php
require_once("../a_config/database.php");
require_once("../a_config/auth.php");

if (!isset($_GET['id'])) {
    die("ID manquant");
}

$id = $_GET['id'];

try {
    $sql = "CALL ps_delete_client(?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header("Location: index.php");
    exit;

} catch (PDOException $e) {
    echo "<p style='color:red'>" . $e->getMessage() . "</p>";
}