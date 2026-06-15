<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if(!$produto){
    die('Produto não encontrado.');
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $delete = $pdo->prepare("DELETE FROM produtos WHERE id=?");
    $delete->execute([$id]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Confirmar Exclusão</h2>

<p><strong>Nome:</strong> <?= htmlspecialchars($produto['nome']) ?></p>
<p><strong>Descrição:</strong> <?= htmlspecialchars($produto['descricao']) ?></p>
<p><strong>Preço:</strong> <?= htmlspecialchars($produto['preco']) ?></p>
<p><strong>Estoque:</strong> <?= htmlspecialchars($produto['estoque']) ?></p>

<form method="POST">
    <button class="btn btn-excluir">Confirmar Exclusão</button>
</form>

<?php include __DIR__ . '/views/rodape.php'; ?>
