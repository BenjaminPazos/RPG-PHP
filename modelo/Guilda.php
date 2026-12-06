<?php

class Guilda
{
    private string $nomeGuilda;
    private int $forcaColetiva;
    private int $nivelGuilda;
    private int $vidaGuilda;
    private array $personagens;
    private array $treinados;


    public function __construct(string $nomeGuilda)
    {
        $this->nomeGuilda = $nomeGuilda;
        $this->nivelGuilda = 1;
        $this->vidaGuilda = 0;
        $this->personagens = [];
        $this->forcaColetiva = $this->ObterForca();
    }
    public function verificarLimite()
    {
        $limite = $this->nivelGuilda * 2;
        if (count($this->personagens) >= $limite) {
            return false;
        } else {
            return true;
        }
    }

    public function removerPersonagem(int $id)
    {
        foreach ($this->personagens as $indice => $personagem) {
            if ($personagem->getId() == $id) {
                unset($this->personagens[$indice]);
                break;
            }
        }
    }

    public function subirNivel()
    {
        if ($this->nivelGuilda < 3) {
            $this->nivelGuilda++;
            return "Sua Guilda subiu de nível! ";
        } else {
            return "Sua Guilda já está no nível máximo ";
        }
    }
    public function addPersonagem(object $personagem)
    {
        $this->personagens[] = $personagem;
    }
    public function addTreinados(object $personagem)
    {
        $this->treinados[] = $personagem;
    }
    public function ObterForca()
    {
        $forcaColetiva = 0;
        foreach ($this->personagens as $personagem) {
            $forcaColetiva += $personagem->getAtaque();
        }
        return $forcaColetiva;
    }

    public function getNivelGuilda()
    {
        return $this->nivelGuilda;
    }

    public function setNivelGuilda(int $nivelGuilda)
    {
        $this->nivelGuilda = $nivelGuilda;

        return $this;
    }

    public function getPersonagens()
    {
        return $this->personagens;
    }

    public function setPersonagens(array $personagens)
    {
        $this->personagens = $personagens;

        return $this;
    }

    public function getForcaColetiva()
    {
        return $this->forcaColetiva;
    }

    public function setForcaColetiva(int $forcaColetiva)
    {
        $this->forcaColetiva = $forcaColetiva;

        return $this;
    }

    public function getNomeGuilda()
    {
        return $this->nomeGuilda;
    }

    public function setNomeGuilda(string $nomeGuilda)
    {
        $this->nomeGuilda = $nomeGuilda;

        return $this;
    }
    public function ObterVida()
    {
        $vida = 0;
        foreach ($this->personagens as $personagem) {
            $vida += $personagem->getVida();
        }
        $this->vidaGuilda = $vida;
    }
    public function getVidaGuilda()
    {
        return $this->vidaGuilda;
    }

    public function setVidaGuilda(int $vidaGuilda)
    {
        $this->vidaGuilda = $vidaGuilda;

        return $this;
    }
}
