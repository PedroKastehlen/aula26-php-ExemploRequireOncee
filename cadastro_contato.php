<?php
require_once __DIR__ . '/config/config.php';
$pdo = Config::getConfig();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);

    $stmt = $pdo->prepare("INSERT INTO contatos(nome,email,telefone) VALUES(?,?,?)");
    $stmt->execute([$nome, $email, $telefone]);

    header('Location: index.php');
    exit;
}

include __DIR__ . '/views/cabecalho.php';
?>

<h2>Cadastrar Contato</h2>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="text" name="telefone" placeholder="Telefone">
    <button class="btn btn-cadastrar">Salvar</button>
</form>

<?php include __DIR__ .'/views/rodape.php'; ?>
