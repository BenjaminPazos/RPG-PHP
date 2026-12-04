<?php

class Arqueiro extends Personagem
{
    private int $precisao;

    public function __construct(string $nome, int $nivel)
    {
        parent::__construct($nome, $nivel);
        $this->atualizarAtributos($nivel);
    }

    public function getClasse() {
        return "arqueiro";
    }

    #[Override]
    public function atualizarAtributos(int $nivel)
    {
        $this->ataque = $nivel * 6;
        $this->vida = $nivel * 20;
        $this->precisao = $nivel * 15;
    }
    #[Override]
    public function atacar()
    {
        return $this->habilidade();
    }
    #[Override]
    public function habilidade() {
        if (rand(1, 100) <= $this->precisao) {
            $dano = $this->ataque * 2;
            $this->critico = "crítico";
            return $dano;
        } else {
            $this->critico = "";
            return $this->ataque;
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
        $this->vida = $this->nivel * 15;
    }
    public function getPrecisao()
    {
        return $this->precisao;
    }

    public function setPrecisao(int $precisao)
    {
        $this->precisao = $precisao;

        return $this;
    }
}
