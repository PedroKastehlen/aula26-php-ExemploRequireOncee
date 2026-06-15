<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$produto = $stmt->fetch();

if(!$produto){
    die('Produto não encontrado.');
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $preco = trim($_POST['preco']);
    $estoque = trim($_POST['estoque']);

    $update = $pdo->prepare("UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=? WHERE id=?");
    $update->execute([$nome, $descricao, $preco, $estoque, $id]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Editar Produto</h2>

<form method="POST">
    <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>
    <input type="text" name="descricao" value="<?= htmlspecialchars($produto['descricao']) ?>" required>
    <input type="number" name="preco" value="<?= htmlspecialchars($produto['preco']) ?>" required>
    <input type="number" name="estoque" value="<?= htmlspecialchars($produto['estoque']) ?>" required>
    <button class="btn btn-editar">Atualizar</button>
</form>

<?php include __DIR__ . '/views/rodape.php'; ?>
