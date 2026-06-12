<?php
require_once "config/config.php";

class ClienteDAO{
    private $conn;

    public function __construct(){
        $this->conn = Config::getConfig();
    }

    public function create(Cliente $c) {
        $sql = "INSERT INTO clientes (nome,cpf, email, telefone, endereco) 
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),     // nome
            $c->getCpf(),     // Cpf
            $c->getEmail(),    // email
            $c->getTelefone(), // Telefone
            $c->getEndereco(), // Endereço

        ]);

        $c->setId($this->conn->lastInsertId()); // ID gerado
        return $c;  // retorna o objeto com o ID preenchido
    }

    public function read($id) {
        $sql = "SELECT * FROM clientes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$dados) return null;
        
        $c = new Cliente($dados['nome'],$dados['cpf'],$dados['email'], $dados['telefone'],$dados['endereco']);
        $c->setId($dados['id']);
        //$c->setId($dados['id']);
        return $c;
    }

    public function readAll() {
        $sql = "SELECT * FROM clientes ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $clientes = [];
    
        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
          $c = new Cliente(
            $dados['nome'],
            $dados['cpf'],
            $dados['email'],
            $dados['telefone'],
            $dados['endereco']
            
          );
          $c->setId($dados['id']);
          $clientes[] = $c; // adiciona ao array
        }
        return $clientes;
    }

}
?>