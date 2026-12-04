<?php
require_once("modelo/Personagem.php");
require_once("modelo/Arqueiro.php");
require_once("modelo/Guerreiro.php");
require_once("modelo/Mago.php");
require_once("util/Conexao.php");

class PersonagemDAO
{
    public function inserir(Personagem $personagem)
    {
        $sql = "INSERT INTO Personagem
                    (nome, classe, nivel, 
                    ataque, vida, defesa, mana, precisao, critico)
                VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if ($personagem instanceof Guerreiro) {
            $stm->execute(array(
                $personagem->getNome(),
                $personagem->getClasse(),
                $personagem->getNivel(),
                $personagem->getAtaque(),
                $personagem->getVida(),
                $personagem->getDefesa(),
                null,
                null,
                $personagem->getCritico()
            ));
        } else if ($personagem instanceof Arqueiro) {
            $stm->execute(array(
                $personagem->getNome(),
                $personagem->getClasse(),
                $personagem->getNivel(),
                $personagem->getAtaque(),
                $personagem->getVida(),
                null,
                null,
                $personagem->getPrecisao(),
                $personagem->getCritico()
            ));
        } else if ($personagem instanceof Mago) {
            $stm->execute(array(
                $personagem->getNome(),
                $personagem->getNivel(),
                $personagem->getAtaque(),
                $personagem->getVida(),
                null,
                $personagem->getMana(),
                null,
                $personagem->getCritico()
            ));
        }
    }
    public function listar()
    {
        $sql = "SELECT * FROM Personagem";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();
        $personagens = $this->mapear($dados);
        return $personagens;
    }
    private function mapear(array $dados): array
    {
        $personagens = [];

        foreach ($dados as $d) {
            $classe = $d['classe'];
            $personagem = null;
            if ($classe == "guerreiro") {
                $personagem = new Guerreiro($d["nome"], $d["nivel"]);
            } else if ($classe == "arqueiro") {
                $personagem = new Arqueiro($d["nome"], $d["nivel"]);
            } else if ($classe == "mago") {
                $personagem = new Mago($d["nome"], $d["nivel"]);
            } else {
                continue;
            }
            $personagem->setId($d["id"]);
            array_push($personagens, $personagem);
        }
        return $personagens;
    }

    public function buscarPorId(int $idPersonagem)
    {
        $sql = "SELECT * FROM Personagem WHERE id = $idPersonagem";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();
        if (count($dados) == 1) {
            $personagem = $this->mapear($dados);
            return $personagem[0];
        } else {
            return null;
        }
    }
    public function excluirPorId(int $idPersonagem)
    {
        $sql = "DELETE FROM Personagem WHERE id = $idPersonagem";
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
    }

}
