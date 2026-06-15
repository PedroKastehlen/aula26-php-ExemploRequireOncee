<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $update = $pdo->prepare("UPDATE clientes SET nome=?, cpf=?, email=?, telefone=?, endereco=? WHERE id=?");

    $update->execute([
        $_POST['nome'],
        $_POST['cpf'],
        $_POST['email'],
        $_POST['telefone'],
        $_POST['endereco'],
        $id
    ]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Editar Cliente</h2>

<form method="POST">
    <input type="text" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" required>
    <input type="text" name="cpf" value="<?= htmlspecialchars($cliente['cpf']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($cliente['email']) ?>">
    <input type="text" name="telefone" value="<?= htmlspecialchars($cliente['telefone']) ?>">
    <textarea name="endereco"><?= htmlspecialchars($cliente['endereco']) ?></textarea>

    <button class="btn btn-editar">Atualizar</button>
</form>

<?php include __DIR__ . '/views/rodape.php'; ?>
