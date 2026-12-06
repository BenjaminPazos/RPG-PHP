<?php

class GuildaInimiga {
    private string $nome;
    private int $forca;
    private int $vida;
    private int $dano;

    public function __construct(string $nome, int $forca, int $vida, int $dano) {
        $this->nome = $nome;
        $this->forca = $forca;
        $this->vida = $vida; 
        $this->dano = $dano;
    }
    public function __toString()
    {
        $dados = $this->nome . " | Força: ". $this->forca . "     ";
        return $dados;
    }
    public function danoSofrido(int $danoSofrido){
        $this->vida -= $danoSofrido;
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

    public function getForca()
    {
        return $this->forca;
    }

    public function setForca(int $forca)
    {
        $this->forca = $forca;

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

    public function getDano()
    {
        return $this->dano;
    }

    public function setDano(int $dano)
    {
        $this->dano = $dano;

        return $this;
    }
}