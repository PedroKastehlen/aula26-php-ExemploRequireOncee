<?php

class Cliente{
    public $nome;
    public $cpf;
    public $email;
    public $telefone;
    public $endereco;
    public $id;

    public function __construct($nome,$cpf,$email,$telefone,$endereco,$id = null){
    $this->setNome($nome);
    $this->setCpf($cpf);
    $this->setEmail($email);
    $this->setTelefone($telefone);
    $this->setEndereco($endereco);
    $this->setId($id);
  }

  public function getNome()  { return $this->nome; }
  public function getCpf()  { return $this->cpf; }
  public function getEmail() { return $this->email; }
  public function getTelefone() { return $this->telefone; }
  public function getEndereco() { return $this->endereco; }
  public function getId() { return $this->id; }


  public function setNome($n)  { $this->nome = trim($n); }
  public function setEmail($e) {
    if (!filter_var($e, FILTER_VALIDATE_EMAIL))
      throw new Exception("Email inválido");
    $this->email = $e;
  }
  public function setTelefone($t){ 
    $this->telefone  = trim($t);
    // 2. Remove parênteses, traços e espaços para validar apenas os números puros
    // Exemplo: "(11) 99999-1111" vira "11999991111"
    $apenasNumeros = preg_replace('/[^0-9]/', '', $telefoneLimpo);

    // 3. Define o padrão Regex: Aceita de 10 a 11 dígitos numéricos puramente
    // (DDD com 2 dígitos + número com 8 ou 9 dígitos)
    $padraoCelular = '/^[0-9]{10,11}$/';

    // 4. Se não bater com o padrão, disparamos a exceção
    if (!preg_match($padraoCelular, $apenasNumeros)) {
        throw new Exception("Telefone inválido. Insira o DDD e o número corretamente.");
    }

    // Se estiver tudo certo, guarda o telefone formatado original ou limpo
    $this->telefone = $telefoneLimpo;

  }
  public function setId($id)  { $this->id = $id; }

  public function __toString() {
    return "{$this->nome} {$this->cpf} <{$this->email}> — {$this->telefone} {$this->endereco} ";
  }

}

