<?php

require_once("Personagem.php");

class Mago extends Personagem
{
    private int $mana;

    public function __construct(string $nome, int $nivel)
    {
        parent::__construct($nome, $nivel);
        $this->atualizarAtributos($nivel);
    }
    #[Override]
    public function getClasse()
    {
        return "mago";
    }
    #[Override]
    public function atualizarAtributos(int $nivel)
    {
        $this->ataque = $nivel * 8;
        $this->vida = $nivel * 20;
        $this->mana = $nivel * 20;
    }
    #[Override]
    public function atacar()
    {
        if (rand(1, 12) == 12) {
            $dano = $this->ataque * 2;
            $this->critico = "crítico";
            return $dano + $this->Habilidade();
        } else {
            $this->critico = "";
            return $this->ataque + $this->Habilidade();
        }
    }
    #[Override]
    public function Habilidade()
    {
        if ($this->mana < 20) {
            $this->mana += 10;
            return 0;
        } else {
            $bonus = $this->mana / 2;
            $this->mana = 0;
            return $bonus;
        }
    }
    #[Override]
    public function danoSofrido(int $danoSofrido)
    {
        $this->vida = max(0, $this->vida - $danoSofrido);
    }
    #[Override]
    public function restaurarVida()
    {
        $this->vida = $this->nivel * 12;
    }
    public function getMana()
    {
        return $this->mana;
    }

    public function setMana(int $mana)
    {
        $this->mana = $mana;

        return $this;
    }
}
