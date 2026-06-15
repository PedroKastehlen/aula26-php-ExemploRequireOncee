<?php
function obterContatos(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM contatos ORDER BY id DESC");
    return $stmt->fetchAll();

}   
    
function obterClientes(PDO $pdo): array {
        
    $stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
    return $stmt->fetchAll();

}

function obterProdutos(PDO $pdo): array{
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
    return $stmt->fetchAll();
}

function exibirTabelaContatos(array $contatos): void {
    echo '<h2>Lista de Contatos</h2>';
    echo '<a class="btn btn-cadastrar" href="cadastro_contato.php">Novo Contato</a><br><br>';

    echo '<table>';
    echo '<tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Editar</th>
            <th>Excluir</th>
          </tr>';

    foreach($contatos as $contato){
        echo '<tr>';
        echo '<td>' . $contato->id . '</td>';
        echo '<td>' . htmlspecialchars($contato->nome) . '</td>';
        echo '<td>' . htmlspecialchars($contato->email) . '</td>';
        echo '<td>' . htmlspecialchars($contato->telefone) . '</td>';
        echo '<td><a class="btn btn-editar" href="editar_contato.php?id=' . $contato->id . '">Editar</a></td>';
        echo '<td><a class="btn btn-excluir" href="excluir_contato.php?id=' . $contato->id . '">Excluir</a></td>';
        echo '</tr>';
    }

    echo '</table>';
}

function exibirTabelaClientes(array $clientes): void {
    echo '<h2>Lista de Clientes</h2>';
    echo '<a class="btn btn-cadastrar" href="cadastro_cliente.php">Novo Cliente</a><br><br>';

    echo '<table>';
    echo '<tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Cpf</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Endereco</th>
            <th>Editar</th>
            <th>Excluir</th>
          </tr>';

    foreach($clientes as $cliente){
        echo '<tr>';
        echo '<td>' . $cliente->id . '</td>';
        echo '<td>' . htmlspecialchars($cliente->nome) . '</td>';
        echo '<td>' . htmlspecialchars($cliente->cpf) . '</td>';
        echo '<td>' . htmlspecialchars($cliente->email) . '</td>';
        echo '<td>' . htmlspecialchars($cliente->telefone) . '</td>';
        echo '<td>' . htmlspecialchars($cliente->endereco) . '</td>';
        echo '<td><a class="btn btn-editar" href="editar_cliente.php?id=' . $cliente->id . '">Editar</a></td>';
        echo '<td><a class="btn btn-excluir" href="excluir_cliente.php?id=' . $cliente->id . '">Excluir</a></td>';
        echo '</tr>';
    }


    echo '</table>';
}

function exibirTabelaProdutos(array $produtos): void{
    echo '<h2>Lista de Produtos</h2>';
    echo '<a class="btn btn-cadastrar" href="cadastro_produto.php">Novo Produto</a><br><br>';

    echo '<table>';
    echo '<tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Descricao</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Editar</th>
            <th>Excluir</th>
          </tr>';

    foreach($produtos as $produto){
        echo '<tr>';
        echo '<td>' . $produto->id . '</td>';
        echo '<td>' . htmlspecialchars($produto->nome) . '</td>';
        echo '<td>' . htmlspecialchars($produto->descricao) . '</td>';
        echo '<td>' . htmlspecialchars($produto->preco) . '</td>';
        echo '<td>' . htmlspecialchars($produto->estoque) . '</td>';
        echo '<td><a class="btn btn-editar" href="editar_produto.php?id=' . $produto->id . '">Editar</a></td>';
        echo '<td><a class="btn btn-excluir" href="excluir_produto.php?id=' . $produto->id . '">Excluir</a></td>';
        echo '</tr>';
    }

    echo '</table>';
}
?>
