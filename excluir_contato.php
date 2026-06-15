<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM contatos WHERE id=?");
$stmt->execute([$id]);
$contato = $stmt->fetch();

if(!$contato){
    die('Contato não encontrado.');
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $delete = $pdo->prepare("DELETE FROM contatos WHERE id=?");
    $delete->execute([$id]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Confirmar Exclusão</h2>

<p><strong>Nome:</strong> <?= htmlspecialchars($contato['nome']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($contato['email']) ?></p>

<form method="POST">
    <button class="btn btn-excluir">Confirmar Exclusão</button>
</form>

<?php include __DIR__ . '/views/rodape.php'; ?>
