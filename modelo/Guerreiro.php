<?php

require_once("Personagem.php");

class Guerreiro extends Personagem
{
    private int $defesa;

    public function __construct(string $nome, int $nivel)
    {
        parent::__construct($nome, $nivel);
        $this->atualizarAtributos($nivel);
    }
    #[Override]
    public function getClasse()
    {
        return "guerreiro";
    }
    #[Override]
    public function atualizarAtributos(int $nivel)
    {
        $this->ataque = $nivel * 7;
        $this->vida = $nivel * 25;
        $this->defesa = $nivel * 2;
    }
    #[Override]
    public function atacar()
    {
        if (rand(1, 12) == 12) {
            $dano = $this->ataque * 2;
            $this->critico = "crítico";
            return $dano;
        } else {
            $this->critico = "";
            return $this->ataque;
        }
    }
    #[Override]
    public function habilidade()
    {
        return $this->defesa;
    }
    public function getDefesa()
    {
        return $this->defesa;
    }

    #[Override]
    public function danoSofrido(int $danoSofrido)
    {
        $reducao = min($this->habilidade(),(int) floor($danoSofrido * 0.7));
        $this->vida = max(0, $this->vida - ($danoSofrido - $reducao));
    }
    #[Override]
    public function restaurarVida()
    {
        $this->vida = $this->nivel * 20;
    }
    public function setDefesa(int $defesa)
    {
        $this->defesa = $defesa;

        return $this;
    }
}
