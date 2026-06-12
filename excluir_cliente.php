<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $delete = $pdo->prepare("DELETE FROM clientes WHERE id=?");
    $delete->execute([$id]);

    header('Location: clientes.php');
    exit;
}

include 'cabecalho.php';
?>

<h2>Excluir Cliente</h2>

<p>Deseja excluir o cliente <strong><?= htmlspecialchars($cliente['nome']) ?></strong>?</p>

<form method="POST">
    <button class="btn btn-excluir">Confirmar Exclusão</button>
</form>

<?php include 'rodape.php'; ?>
