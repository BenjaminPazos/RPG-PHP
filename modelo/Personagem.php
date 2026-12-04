<?php

abstract class Personagem {
    protected int $id;
    protected string $nome;
    protected int $nivel;
    protected int $ataque;
    protected int $vida;
    protected string $critico;


    public function __construct(string $nome, int $nivel) 
    {
        $this->nome = $nome;
        $this->nivel = $nivel;   
        $this->critico = ""; 
    }
    public function __toString()
    {
        $dados = sprintf(
            "%d | %s | %s | Nv. %d | ataque: %d | vida: %d",
            $this->id,
            $this->getNome(),
            $this->getClasse(),
            $this->getNivel(),
            $this->getAtaque(),
            $this->getVida(),
        );
        return $dados;
    }
    public abstract function getClasse();


    public function subirNivel(){
        if ($this->nivel >= 5){
            return " teve nível máximo atingido ";
        } else {
            $this->nivel++;
            $this->atualizarAtributos($this->nivel);
            return " subiu de nível! ";
        }
        
    }
    abstract public function atualizarAtributos(int $nivel);
    abstract public function atacar();
    abstract public function habilidade();
    abstract public function danoSofrido(int $danoSofrido);
    abstract public function restaurarVida();

    public function getId()
    {
        return $this->id;
    }

    public function setId(int $id)
    {
        $this->id = $id;

        return $this;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome(string $nome)
    {
        $this->nome = $nome;

        return $this;
    }

    public function getNivel()
    {
        return $this->nivel;
    }

    public function setNivel(int $nivel)
    {
        $this->nivel = $nivel;

        return $this;
    }

    public function getAtaque()
    {
        return $this->ataque;
    }
 
    public function setAtaque(int $ataque)
    {
        $this->ataque = $ataque;

        return $this;
    }

    public function getVida()
    {
        return $this->vida;
    }

    public function setVida(int $vida)
    {
        $this->vida = $vida;

        return $this;
    }

    public function getCritico()
    {
        return $this->critico;
    }

    public function setCritico(string $critico)
    {
        $this->critico = $critico;

        return $this;
    }
}