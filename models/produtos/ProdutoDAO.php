<?php
require_once "config/config.php";

class ProdutoDAO{
    private $conn;

    public function __construct(){
        $this->conn = Config::getConfig();
    }

    public function create(Produto $c) {
        $sql = "INSERT INTO produtos (nome,descricao, preco,estoque) 
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $p->getNome(),     // nome
            $p->getDescricao(),     // Descricao
            $p->getPreco(),    // preco
            $p->getEstoque(), // estoque
            

        ]);

        $p->setId($this->conn->lastInsertId()); // ID gerado
        return $p;  // retorna o objeto com o ID preenchido
    }

    public function read($id) {
        $sql = "SELECT * FROM produtos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$dados) return null;
        
        $p = new Produto($dados['nome'],$dados['descricao'],$dados['preco'], $dados['estoque']);
        $p->setId($dados['id']);
        //$p->setId($dados['id']);
        return $p;
    }

     public function readAll() {
        $sql = "SELECT * FROM produtos ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $produtos = [];
    
        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
          $p = new Produto(
            $dados['nome'],
            $dados['descricao'],
            $dados['preco'],
            $dados['estoque']
          );
          $p->setId($dados['id']);
          $produtos[] = $p; // adiciona ao array
        }
        return $produtos;
    }
}
           
?>