<?php
class Produto{
    private $nome;
    private $descricao;
    private $preco;
    private $estoque;
    private $id;

    public function __construct($nome,$descricao,$preco,$estoque,$id = null){
    $this->setNome($nome);
    $this->setDescricao($descricao);
    $this->setPreco($preco);
    $this->setEstoque($estoque);
    $this->setId($id);
  }

  public function getNome()  { return $this->nome; }
  public function getDescricao() { return $this->descricao; }
  public function getPreco() { return $this->preco; }
  public function getEstoque() { return $this->estoque; }
  public function getId() { return $this->id; }


  public function setNome($n)  { $this->nome = trim($n); }
  public function setDescricao($d){ $this->descricao  = trim($c);}
  public function setPreco($p){ $this->preco  = trim($p);}
  public function setEstoque($e){ $this->estoque  = trim($e);}
  public function setId($id)  { $this->id = $id; }
  public function __toString() { return "{$this->nome} <{$this->descricao}> — {$this->preco} {$this->estoque}";}

}
?>
