<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $delete = $pdo->prepare("DELETE FROM clientes WHERE id=?");
    $delete->execute([$id]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Excluir Cliente</h2>

<p>Deseja excluir o cliente <strong><?= htmlspecialchars($cliente['nome']) ?></strong>?</p>

<form method="POST">
    <button class="btn btn-excluir">Confirmar Exclusão</button>
</form>

<?php include __DIR__ . '/views/rodape.php'; ?>
