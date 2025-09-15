<?php
require_once 'Conexao.php';
$pdo = Conexao::getInstance();

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM joias WHERE id=:id");
    $stmt->execute([':id'=>$id]);
}
header("Location: index.php");
exit;
