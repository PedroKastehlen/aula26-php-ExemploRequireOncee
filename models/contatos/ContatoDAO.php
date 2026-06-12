<?php
require_once "config/config.php";

class ContatoDAO{
    private $conn;

    public function __construct(){
        $this->conn = Config::getConfig();
    }

    public function create(Contato $c) {
        $sql = "INSERT INTO contatos (nome, email, telefone) 
                VALUES (?, ?, ?, )";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            $c->getNome(),     // nome
            $c->getEmail(),    // email
            $c->getTelefone(), // Telefone

        ]);

        $c->setId($this->conn->lastInsertId()); // ID gerado
        return $c;  // retorna o objeto com o ID preenchido
    }

    public function read($id) {
        $sql = "SELECT * FROM contatos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$dados) return null;
        
        $c = new Contato($dados['nome'],$dados['email'], $dados['telefone']);
        $c->setId($dados['id']);
        //$c->setId($dados['id']);
        return $c;
    }
    public function readAll() {
        $sql = "SELECT * FROM contatos ORDER BY nome";
        $stmt = $this->conn->query($sql);
        $contatos = [];
    
        while ($dados = $stmt->fetch(PDO::FETCH_ASSOC)) {
          $c = new Contato(
            $dados['nome'],
            $dados['email'],
            $dados['telefone']
            
          );
          $c->setId($dados['id']);
          $contatos[] = $c; // adiciona ao array
        }
        return $contatos;
    }

}
?>