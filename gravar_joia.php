<?php
require_once 'Conexao.php';
require_once 'joiaFactory.php';

// Obter conexão
$pdo = Conexao::getInstance();

// Receber dados do POST
$id = $_POST['id'] ?? null;
$dados = [
    'id' => $id !== '' ? $id : null, // garantir null se vazio
    'nome' => $_POST['nome'] ?? '',
    'tipo' => $_POST['tipo'] ?? '',
    'preco' => $_POST['preco'] ?? 0,
    'quantidade' => $_POST['quantidade'] ?? 0
];

// Criar objeto Joia via Factory
$joia = JoiaFactory::criar($dados);

if ($joia->id) {
    // Atualizar joia existente
    $stmt = $pdo->prepare("UPDATE joias SET nome=:nome, tipo=:tipo, preco=:preco, quantidade=:quantidade WHERE id=:id");
    $stmt->execute([
        ':nome' => $joia->nome,
        ':tipo' => $joia->tipo,
        ':preco' => $joia->preco,
        ':quantidade' => $joia->quantidade,
        ':id' => $joia->id
    ]);
} else {
    // Inserir nova joia
    $stmt = $pdo->prepare("INSERT INTO joias (nome, tipo, preco, quantidade) VALUES (:nome, :tipo, :preco, :quantidade)");
    $stmt->execute([
        ':nome' => $joia->nome,
        ':tipo' => $joia->tipo,
        ':preco' => $joia->preco,
        ':quantidade' => $joia->quantidade
    ]);
}

// Redirecionar de volta para a lista
header("Location: index.php");
exit;
