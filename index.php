<?php
require_once __DIR__ . '/config/config.php';

// 2. BUSCA A CONEXÃO CORRETA: Como o método é static, usamos os dois pontos (::)
$pdo = Config::getConfig();

require_once __DIR__ . '/models/contatos/Contato.php';
require_once __DIR__ . '/models/contatos/ContatoDAO.php';
require_once __DIR__ . '/models/clientes/Cliente.php';
require_once __DIR__ . '/models/clientes/ClienteDAO.php';
require_once __DIR__ . '/models/produtos/Produto.php';
require_once __DIR__ . '/models/produtos/ProdutoDAO.php';
require_once __DIR__ . '/models/funcoes.php';

$pagina = isset($_GET['p']) ? $_GET['p'] : 'contatos';

switch ($pagina){

    case 'contatos':

        
        $contatoDAO = new ContatoDAO();
        $contatos = $contatoDAO->readAll();

        include __DIR__ . '/views/cabecalho.php';
        exibirTabelaContatos($contatos);
        include __DIR__ . '/views/rodape.php';
        break;

    case 'contato-novo';

        include __DIR__ . '/views/cabecalho.php';

        echo "<h2> Aqui vai aparecer o formulário de cadastro futuramente </h2>";
        include __DIR__ . '/views/rodape.php';
        break;

    
    case 'clientes':

        $clienteDAO = new ClienteDAO();
        $clientes = $clienteDAO->readAll();

        include __DIR__ . '/views/cabecalho.php';
        exibirTabelaClientes($clientes);
        include __DIR__ . '/views/rodape.php';
        break;
        
    case 'cliente-novo';
    
        include __DIR__ . '/views/cabecalho.php';

        echo "<h2> Aqui vai aparecer o formulário de cadastro futuramente </h2>";
        include   __DIR__ . '/views/rodape.php';
        break;

    case 'produtos':
        $produtoDAO = new ProdutoDAO();
        $produtos = $produtoDAO->readAll();
    
        include __DIR__ . '/views/cabecalho.php';
        exibirTabelaProdutos($produtos);
        include __DIR__ . '/views/rodape.php';
        break;

    case 'produto-novo';
        include __DIR__ . '/views/cabecalho.php';
        echo "<h2> Aqui vai aparecer o formulário de cadastro futuramente </h2>";
        include __DIR__ . '/views/rodape.php';
        break;

        default:

        http_response_code(404);
        include __DIR__ . '/views/cabecalho.php';
        echo "<h2>Erro 404 - Página Não Encontrada! </h2>";
        echo "<p>O recurso solicitado não existe no novo sistema. </p>";
        break;


    
    }
?>
