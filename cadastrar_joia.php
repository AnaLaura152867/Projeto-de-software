<?php
require_once 'Conexao.php';
$pdo = Conexao::getInstance();

$id = $_GET['id'] ?? null;
$jewelry = ['nome'=>'','tipo'=>'','preco'=>0,'quantidade'=>0];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM joias WHERE id=:id");
    $stmt->execute([':id'=>$id]);
    $jewelry = $stmt->fetch();
    if (!$jewelry) { echo "Joia não encontrada."; exit; }
}
?>
<!-- HTML do formulário com CSS interno mantido -->

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title><?= $id ? 'Editar' : 'Cadastrar' ?> Joia</title>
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

/* Formulário em card */
form {
    background: #fff;
    padding: 2rem;
    max-width: 500px;
    margin: 0 auto 2rem auto;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

label {
    display: flex;
    flex-direction: column;
    font-weight: bold;
    color: #555;
}

input[type="text"],
input[type="number"] {
    padding: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-top: 0.3rem;
    font-size: 1rem;
}

/* Botão */
button {
    background: #bfa14c;
    color: #fff;
    border: none;
    padding: 0.7rem 1rem;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: #a68c3e;
}

/* Link voltar */
a {
    text-decoration: none;
    color: #fff;
    background: #bfa14c;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    transition: background 0.3s;
    display: inline-block;
    margin-top: 1rem;
}

a:hover {
    background: #a68c3e;
}

/* Responsividade */
@media (max-width: 600px) {
    body {
        padding: 1rem;
    }

    form {
        padding: 1rem;
    }

    input[type="text"],
    input[type="number"],
    button,
    a {
        font-size: 0.9rem;
        padding: 0.5rem;
    }
}
</style>
</head>
<body>

<h1><?= $id ? 'Editar' : 'Cadastrar' ?> Joia</h1>

<form method="post" action="gravar_joia.php">
    <input type="hidden" name="id" value="<?= $id ?>">
    <label>Nome:
        <input type="text" name="nome" value="<?= htmlspecialchars($jewelry['nome']) ?>" required>
    </label>
    <label>Tipo:
        <input type="text" name="tipo" value="<?= htmlspecialchars($jewelry['tipo']) ?>">
    </label>
    <label>Preço:
        <input type="number" step="0.01" name="preco" value="<?= $jewelry['preco'] ?>">
    </label>
    <label>Quantidade:
        <input type="number" name="quantidade" value="<?= $jewelry['quantidade'] ?>">
    </label>
    <button type="submit">Salvar</button>
</form>

<a href="index.php">Voltar</a>

</body>
</html>
