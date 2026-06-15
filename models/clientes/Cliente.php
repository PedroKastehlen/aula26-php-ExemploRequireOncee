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

  public function setCpf($c) { 
        $this->cpf = trim($c); 
  
        // 1. Remove pontos e traços para validar apenas os números puros
        // Exemplo: "123.456.789-00" vira "123456789
  }
  public function setTelefone($t) { 
        // 1. Remove espaços normais do início e fim
        $original = trim($t);
        
        // 2. Remove rigorosamente tudo o que NÃO for número (0-9)
        // Isso elimina traços, parênteses, espaços normais e espaços especiais (\s)
        $apenasNumeros = preg_replace('/[^0-9]/', '', $original);

        // 3. Define o padrão: Aceita de 10 a 11 dígitos numéricos puros
        $padraoCelular = '/^[0-9]{10,11}$/';

        // 4. Se não bater com o padrão de tamanho, dispara a exceção
        if (!preg_match($padraoCelular, $apenasNumeros)) {
            throw new Exception("Telefone inválido [Recebido: " . $original . "]. Insira o DDD e o número corretamente.");
        }

        // Se passou na validação, salvamos o telefone formatado original
        $this->telefone = $original;
    }

  public function setEndereco($end) { 
        $this->endereco = trim($end); 
    }
  public function setId($id)  { $this->id = $id; }

  public function __toString() {
    return "{$this->nome} {$this->cpf} <{$this->email}> — {$this->telefone} {$this->endereco} ";
  }

}

