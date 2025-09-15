<?php
require_once 'Conexao.php';
$pdo = Conexao::getInstance();
$joias = $pdo->query("SELECT * FROM joias ORDER BY nome")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Joias</title>
<style> /* Reset básico */ * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Arial', sans-serif; } /* Body */ body { background: #f9f9f9; padding: 2rem; color: #333; } /* Cabeçalho */ h1 { text-align: center; margin-bottom: 2rem; color: #bfa14c; } /* Links / botões */ a { text-decoration: none; color: #fff; background: #bfa14c; padding: 0.5rem 1rem; border-radius: 6px; transition: background 0.3s; margin-right: 0.5rem; display: inline-block; } a:hover { background: #a68c3e; } /* Tabela */ table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); } th, td { padding: 12px; text-align: left; } th { background: #f0e6d2; color: #333; } tr:nth-child(even) { background: #fafafa; } tr:hover { background: #f5f5f5; } /* Card de detalhes */ .card { background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 1.5rem; max-width: 600px; margin: 2rem auto; } .card h2 { color: #bfa14c; margin-bottom: 1rem; } .card p { margin: 0.5rem 0; } .card span { font-weight: bold; } /* Responsividade */ @media (max-width: 600px) { body { padding: 1rem; } table, th, td { font-size: 0.9rem; } a { padding: 0.4rem 0.8rem; font-size: 0.9rem; } } </style>
<!-- CSS interno omitido para brevidade (mantém o mesmo do seu projeto) -->
</head>
<body>
<h1>Joias Luanice</h1>
<a href="cadastrar_joia.php">Adicionar Nova Joia</a>
<div class="card">
<table>
<tr>
<th>ID</th><th>Nome</th><th>Tipo</th><th>Preço</th><th>Quantidade</th><th>Ações</th>
</tr>
<?php foreach($joias as $j): ?>
<tr>
<td><?= $j['id'] ?></td>
<td><?= htmlspecialchars($j['nome']) ?></td>
<td><?= htmlspecialchars($j['tipo']) ?></td>
<td>R$ <?= number_format($j['preco'],2,',','.') ?></td>
<td><?= $j['quantidade'] ?></td>

<td>
<a href="detalhes_joia.php?id=<?= $j['id'] ?>">Detalhes</a> | 
<a href="cadastrar_joia.php?id=<?= $j['id'] ?>">Editar</a> | 
<a href="excluir_joia.php?id=<?= $j['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta joia?');">🗑️</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>
