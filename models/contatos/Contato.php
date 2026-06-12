<?php 

class  Contato{
    public $nome;
    public $email;
    public $telefone;
    public $id;

    public function __construct($nome,$email,$telefone,$id = null){

    $this->setNome($nome);
    $this->setEmail($email);
    $this->setTelefone($telefone);
    $this->setId($id);

    }
    public function getNome(){ return $this->nome;}
    public function getEmail(){ return $this->email;}
    public function getTelefone(){ return $this->telefone;}
    public function getId(){ return $this->id;}

    public function setNome($n) { $this->nome = trim($n); }
    public function setEmail($e) { 
        if(!filter_var($e, FILTER_VALIDATE_EMAIL))
            throw new Exception("Email inválido");
        $this->email = trim($e); 
    }
    public function setTelefone($t) { 
        $this->telefone = trim($t);

        //$this->telefone = maxlength(14, (int)$t);
    } 
    public function setId($id)    { $this->id = $id; }

    public function __toString() {
        return "{$this->nome} ,  {$this->email} , {$this->telefone}";
    }
}