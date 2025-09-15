<?php
require_once 'Conexao.php';
$pdo = Conexao::getInstance();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { echo "ID inválido."; exit; }

$stmt = $pdo->prepare("SELECT * FROM joias WHERE id=:id");
$stmt->execute([':id'=>$id]);
$jewelry = $stmt->fetch();
if (!$jewelry) { echo "Joia não encontrada."; exit; }

function formatPrice(float $price): string { return 'R$ '.number_format($price,2,',','.'); }
$totalValue = $jewelry['preco'] * $jewelry['quantidade'];
?>
<!-- HTML com card de detalhes, CSS interno mantido -->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    
    <!-- CSS interno -->
<style>
/* Reset básico */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Arial', sans-serif;
}

/* Body */
body {
    background: #f9f9f9;
    padding: 2rem;
    color: #333;
}

/* Cabeçalho */
h1 {
    text-align: center;
    margin-bottom: 2rem;
    color: #bfa14c;
}

/* Links / botões */
a {
    text-decoration: none;
    color: #fff;
    background: #bfa14c;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    transition: background 0.3s;
    margin-right: 0.5rem;
    display: inline-block;
}

a:hover {
    background: #a68c3e;
}

/* Tabela */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    background: #f0e6d2;
    color: #333;
}

tr:nth-child(even) {
    background: #fafafa;
}

tr:hover {
    background: #f5f5f5;
}

/* Card de detalhes */
.card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 1.5rem;
    max-width: 600px;
    margin: 2rem auto;
}

.card h2 {
    color: #bfa14c;
    margin-bottom: 1rem;
}

.card p {
    margin: 0.5rem 0;
}

.card span {
    font-weight: bold;
}

/* Responsividade */
@media (max-width: 600px) {
    body {
        padding: 1rem;
    }

    table, th, td {
        font-size: 0.9rem;
    }

    a {
        padding: 0.4rem 0.8rem;
        font-size: 0.9rem;
    }
}
</style>

<meta charset="UTF-8">
<title>Detalhes da Joia</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="card">
<h2><?= htmlspecialchars($jewelry['nome']) ?></h2>
<p>Tipo: <?= htmlspecialchars($jewelry['tipo']) ?></p>
<p>Quantidade: <?= $jewelry['quantidade'] ?></p>
<p>Preço unitário: <?= formatPrice($jewelry['preco']) ?></p>
<p>Valor total: <?= formatPrice($totalValue) ?></p>
<p>ID: <?= $jewelry['id'] ?></p>
<a href="index.php">Voltar</a>
</div>
</body>
</html>
