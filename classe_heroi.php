<?php
// ==========================================
// HEROI.PHP — A CLASSE DO HERÓI (BASE DO ALUNO)
// Salve na RAIZ do projeto, ao lado de functions.php, com o nome classe_heroi.php
// Digite você mesmo, linha por linha. Antes de rodar:
//   C:\xampp\php\php.exe -l classe_heroi.php
// ==========================================

// ── TODO AULA 36.1) O molde ──
// Crie a classe Heroi (H maiúsculo):   class Heroi {  }
//   Sem ( ) depois do nome e sem ; depois do }.
//   Dica "par primeiro": digite as duas chaves e depois o miolo.
//   Tudo o que vier abaixo vai DENTRO das chaves da classe.

class Heroi {

    private $nome;
    private $classe;
    private $nivel;
    private $hp_atual;
    private $hp_maximo;

    public function __construct($linha) {
        $this->nome = $linha['nome'];
        $this->classe = $linha['classe'];
        $this->nivel = (int) $linha['nivel'];
        $this->hp_atual= (int) $linha['hp_atual'];
        $this->hp_maximo = (int) $linha['hp_maximo'];
      }
 
    public function porcentagemHp() {
        if ($this->hp_maximo <= 0) {
            return 0;
        }

        return (int) (($this->hp_atual / $this->hp_maximo) * 100);
    }

    public function corHp() {
        $porcentagem = $this->porcentagemHp();

        if ($porcentagem >= 60) {
            return '#2ecc71';
        } elseif ($porcentagem >= 30) {
            return '#f39c12';
        }
        return '#e74c3c';
    }

    public function estaVivo() {
        return $this->hp_atual > 0;
    }

    public function atacar() {
        return rolarDado(20) + $this->nivel;
    }

    public function receberDano($dano) {
        $this->hp_atual = max(0, $this->hp_atual - $dano);
    }

    public function curar($cura) {
        $this->hp_atual = min($this->hp_maximo, $this->hp_atual + $cura);
    }

    public function getNome() {
        return $this->nome;
    }




}    



// ── TODO AULA 36.2) Atributos (o que todo herói tem) ──
    // Declare 5 atributos, todos private, cada um terminando em ;
    //   private $nome;   private $classe;   private $nivel;
    //   private $hp_atual;   private $hp_maximo;


    // ── TODO AULA 36.3) Construtor ──
    // public function __construct($linha) { ... }      (2 underlines em __construct)
    // $linha é o array que o buscarHeroi() devolve ($heroi['nome'], etc.).
    // Dentro dele, guarde cada valor no atributo (sempre $this-> na esquerda):
    //   $this->nome      = $linha['nome'];
    //   $this->classe    = $linha['classe'];
    //   $this->nivel     = (int) $linha['nivel'];
    //   $this->hp_atual  = (int) $linha['hp_atual'];
    //   $this->hp_maximo = (int) $linha['hp_maximo'];
    // Conferência: 5 linhas, 5 ponto e vírgula, 5 $this->


    // ── TODO AULA 36.4) porcentagemHp() ──
    // public function porcentagemHp() { ... }
    // Devolva (return) a conta que você já fazia em batalha.php, agora com $this->:
    //   (int) (($this->hp_atual / $this->hp_maximo) * 100)
    // Proteção: se $this->hp_maximo <= 0, devolva 0 antes da conta.
    // Conferência de parênteses: conte até zerar (a linha da conta tem 4 pares).


    // ── TODO AULA 36.5) corHp() ──
    // public function corHp() { ... }
    // Guarde $porcentagem = $this->porcentagemHp();   (chama OUTRO método da classe: $this-> + ( ))
    // >= 60 devolve '#2ecc71';   >= 30 devolve '#f39c12';   senão '#e74c3c'
    // É o mesmo if/elseif/else que está no seu batalha.php, só que com return.


    // ── TODO AULA 36.6) estaVivo() ──
    // public function estaVivo() { ... }
    // Devolva se o HP atual é maior que zero:   return $this->hp_atual > 0;


    // ── TODO AULA 36.7) atacar() ──
    // public function atacar() { ... }
    // Devolva o dano: um dado de 20 faces (a rolarDado() do functions.php) + o nível:
    //   return rolarDado(20) + $this->nivel;


    // ── TODO AULA 36.12) BÔNUS (se der tempo): preparando o duelo ──
    // receberDano($dano): $this->hp_atual = max(0, $this->hp_atual - $dano);
    // curar($cura):       $this->hp_atual = min($this->hp_maximo, $this->hp_atual + $cura);


// FIM DA CLASSE: confira se o } da classe está na coluna 0 (sem espaços antes).
