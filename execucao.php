<?php

require_once("modelo/Guilda.php");
require_once("modelo/Guerreiro.php");
require_once("modelo/Arqueiro.php");
require_once("modelo/Mago.php");
require_once("modelo/GuildaInimiga.php");
require_once("dao/PersonagemDAO.php");


// FUNÇÕES
function escrever(string $texto) // funcao para imprimir letra por letra
{
    foreach (str_split($texto) as $letra) {
        echo $letra;
        usleep(50000);
    }
}
function menu(Guilda $guilda, int $menu, array $GuildasInimigas = null, GuildaInimiga $GuildaInimiga = null) // funcao dos menus
{
    if ($menu == 1) {
        echo strtoupper($guilda->getNomeGuilda()) . ":\n";
        echo "\nNível da Guilda: " . $guilda->getNivelGuilda() . " | Força: " . $guilda->ObterForca();
        echo "\n╭──────────────────────────────╮\n";
        echo "│  ⚔ Administre sua guilda ⚔   │\n";
        echo "├──────────────────────────────┤\n";
        echo "│                              │\n";
        echo "│  [1] Personagens             │\n";
        echo "│  [2] Listar sua guilda       │\n";
        echo "│  [3] Procurar personagem     │\n";
        echo "│  [4] Excluir personagem      │\n";
        echo "│  [5] Guildas Rivais          │\n";
        echo "│  [6] Configurações           │\n";
        echo "│  [0] Sair                    │\n";
        echo "│                              │\n";
        echo "╰──────────────────────────────╯\n";
    } else if ($menu == 2) {
        echo strtoupper($guilda->getNomeGuilda()) . ":\n";
        echo "\n╭──────────────────────────────╮\n";
        echo "│  ⚔   Gerencie os heróis  ⚔   │\n";
        echo "├──────────────────────────────┤\n";
        echo "│                              │\n";
        echo "│  Adicionar Personagem        │\n";
        echo "│  [1] Guerreiro               │\n";
        echo "│  [2] Arqueiro                │\n";
        echo "│  [3] Mago                    │\n";
        echo "│                              │\n";
        echo "│  Treinar Personagem          │\n";
        echo "│  [4] Treinamento             │\n";
        echo "│  [0] Voltar                  │\n";
        echo "│                              │\n";
        echo "│                              │\n";
        echo "╰──────────────────────────────╯\n";
    } else if ($menu == 3) {
        echo "\n╭──────────────────────────────╮\n";
        echo "│   ⚔   Configurações   ⚔      │\n";
        echo "├──────────────────────────────┤\n";
        echo "│                              │\n";
        echo "│  [1] Livro de Regras         │\n";
        echo "│  [2] Carregar Dados          │\n";
        echo "│  [0] Voltar                  │\n";
        echo "│                              │\n";
        echo "│                              │\n";
        echo "╰──────────────────────────────╯\n";
    } else if ($menu == 4) {
        echo strtoupper($guilda->getNomeGuilda()) . ":\n";
        echo "\nNível da Guilda: " . $guilda->getNivelGuilda() . " | Força: " . $guilda->ObterForca();
        echo "\n╭──────────────────────────────╮\n";
        echo "│   ⚔   Guildas Rivais    ⚔    │\n";
        echo "├──────────────────────────────┤\n";
        echo "│                              │\n";
        echo "│   1 - " . $GuildasInimigas[0] . "│\n";
        echo "│   2 - " . $GuildasInimigas[1] . "│\n";
        echo "│   3 - " . $GuildasInimigas[2] . "│\n";
        echo "│                              │\n";
        echo "│  [1] Atacar                  │\n";
        echo "│  [0] Voltar                  │\n";
        echo "│                              │\n";
        echo "│                              │\n";
        echo "╰──────────────────────────────╯\n";
    } else {
        echo "\n╭──────────────────────────────╮\n";
        echo "│  ⚔       Confronto       ⚔   │\n";
        echo "╰──────────────────────────────╯\n";
        echo "\n Guilda Inimiga: \n";
        echo " - " . $GuildaInimiga->getNome() . "\n - Vida: "  . $GuildaInimiga->getVida();
        echo "\n\n";
        echo "\n Sua Guilda: \n";
        echo " - " . strtoupper($guilda->getNomeGuilda()) . "\n - Vida: " .  $guilda->getVidaGuilda() . "\n\n";
        echo "[1] Escolher Personagem para atacar \n";
    }
}
function limpar() // funcao para apagar o terminal
{
    echo "\033[2J\033[3J\033[H";
}
function defaulte() // mensagem do case se for default, pra nao ter que escrever toda vez
{
    escrever("Opção não existe...");
    sleep(1);
    limpar();
}
function Enter() // mensagem com readline
{
    readline("Pressione Enter para cotinuar");
}

function Ataque(Guilda $guilda, GuildaInimiga $GuildaInimiga, PersonagemDAO $personagemDAO) // funcao do ataque usa foreach pra imprimir os dados dos personagens e para escolher com qual atacar
{
    escrever("O confronto irá começar...");
    sleep(1);
    $menu = 5;
    $batalha = true;
    $derrotados = [];
    $guilda->ObterVida();
    do {
        $derrotados = [];
        limpar();
        $guilda->ObterVida();
        menu($guilda, $menu, null, $GuildaInimiga);
        $opcao = readline("Opção: ");
        if ($opcao == 1) {
            limpar();
            foreach ($guilda->getPersonagens() as $personagem) {
                echo $personagem->getId() . "  - [" . $personagem->getNome() . "] Nv." . $personagem->getNivel() . "\n";
                echo "Vida: " . $personagem->getVida() . "\n";
                echo "Ataque: " . $personagem->getAtaque() . "\n\n";
            }
            $ataqueHeroi = readline("Com qual personagem irá atacar? ");
            $encontrado = false;
            foreach ($guilda->getPersonagens() as $personagem) {
                if ($personagem->getId() == $ataqueHeroi) {
                    $encontrado = true;
                    $danoCausado = $personagem->atacar();
                    $texto = "Ataque: " . $danoCausado . " " . $personagem->getCritico() . "\n";
                    escrever($texto);
                    Enter();
                }
            }
            if (!$encontrado) {
                escrever("Herói não encontrado");
                continue;
            }
            $GuildaInimiga->danoSofrido($danoCausado);

            $texto = "Ataque da Guilda adversária\nDano sofrido por personagem: " . $GuildaInimiga->getDano();
            escrever($texto);
            echo "\n";

            foreach ($guilda->getPersonagens() as $personagem) {
                $personagem->danoSofrido($GuildaInimiga->getDano());
                if ($personagem->getVida() == 0) {
                    $texto = $personagem->getNome() . " foi derrotado... \n";
                    escrever($texto);
                    $derrotados[] = $personagem->getId();
                }
            }
            foreach ($derrotados as $idDerrotado) {
                $guilda->removerPersonagem($idDerrotado);
                $personagemDAO->excluirPorId($idDerrotado);
            }
            Enter();

            $guilda->ObterVida();

            if ($guilda->getVidaGuilda() <= 0) {
                limpar();
                return false;
            }

            if ($GuildaInimiga->getVida() <= 0) {
                limpar();
                return true;
            }
        } else {
            escrever("Opção não existe ");
        }
    } while ($batalha);
}
function GanhouPerdeu(Guilda $guilda, GuildaInimiga $GuildaInimiga, PersonagemDAO $personagemDAO)
{
    if ($guilda->ObterForca() >= $GuildaInimiga->getForca()) {
        $ganhouPerdeu = Ataque($guilda, $GuildaInimiga, $personagemDAO);
        if ($ganhouPerdeu) {
            echo "\n";
            escrever("Você ganhou, seus personagens já podem treinar novamente\n");
            escrever($guilda->subirNivel());
            foreach ($guilda->getPersonagens() as $personagem) {
                $personagem->restaurarVida();
            }
            Enter();
            return true;
        } else {
            echo "\n";
            escrever("Você perdeu!");
            foreach ($guilda->getPersonagens() as $personagem) {
                $personagem->restaurarVida();
            }
        }
        Enter();
        return false;
    } else {
        escrever("Você ainda não possui força suficiente \n");
        Enter();
    }
}
// FIM FUNÇÕES

// TEXTOS
// eu tava testando algumas coisas ai pensei nisso, so que eu acabei nao usando muito dps
$textos =
    [
        "livroDeRegras" => "\nREGRAS DA GUILDA\n\n" .
            "1. Só pode atacar guildas de nível igual ou inferior ao seu.\n" .
            "2. Cada personagem pode treinar apenas uma vez antes de cada ataque.\n" .
            "3. Após um ataque, o treinamento é liberado novamente.\n" .
            "4. O nível máximo dos personagens é 5.\n" .
            "5. A habilidade do mago é um bonûs de dano com sua mana, depois de usalo a cada ataque recupera mana.\n" .
            "6. A habilidade do guerreiro é a sua defesa que permite defender até 70% do dano.\n" .
            "7. A habilidade do arqueiro é a sua precisão que faz com que ele tenha mais acertos critícos.\n" .
            "8. O nível máximo da guilda é 3, a cada nível libera 2 espaços de personagens.\n"
            ,
        "Nome" => "Qual o nome do personagem? ",
        "AddSucesso" => " adicionado com sucesso!",
        "AddFalho" => "Limite de personagens atingido\nSuba o nível da Guilda para aumentalo"
    ];
// FIM TEXTOS

// GUILDAS INIMIGAS
// declara as informacoes das guildas inimigas dps percorre para adicionalo na classe
$GuildasInimigas = [];
$InfoGuildasInm =
    [
        "Rastro" => ["forca" => 20, "vida" => 50, "dano" => 7],
        "Angico" => ["forca" => 40, "vida" => 100, "dano" => 10],
        "Grauna" => ["forca" => 80, "vida" => 150, "dano" => 13]
    ];
foreach ($InfoGuildasInm as $nome => $info) {
    $GuildasInimigas[] = new GuildaInimiga($nome, $info["forca"], $info["vida"], $info["dano"]);
}
// FIM GUILDAS INIMIGAS

// CODIGO PRINCIPAl
$personagemDAO = new PersonagemDAO();
$treinados = [];
$recuperou = false;

escrever("Qual é o nome de sua guilda? ");
$nomeGuilda = readline("R: ");
escrever("Seja bem vindo ao mundo de RPG $nomeGuilda!");
sleep(2);
$guilda = new Guilda($nomeGuilda);
// readline("");
// sleep(1);
limpar();

// MENU PRINCIPAL
do {
    $menu = 1;
    limpar();
    menu($guilda, $menu);
    $opcao = readline("Opção: ");
    switch ($opcao) {
        // PERSONAGENS
        case '1':
            do {
                // MENU DOS PERSONAGENS
                $menu = 2;
                limpar();
                menu($guilda, $menu);
                $opcao2 = readline("Opção: ");
                switch ($opcao2) {
                    // GUERREIRO
                    case '1':
                        if ($guilda->verificarLimite()) {
                            escrever($textos["Nome"]);
                            $nome = readline("");
                            $guerreiro = new Guerreiro($nome, 1);
                            $personagemDAO->inserir($guerreiro);
                            $add = $personagemDAO->listar();
                            $guilda->addPersonagem($guerreiro);
                            escrever($nome . $textos["AddSucesso"]);
                            sleep(1);
                        } else {
                            escrever($textos["AddFalho"]);
                            sleep(1);
                        }
                        break;
                    // ARQUEIRO
                    case '2':
                        if ($guilda->verificarLimite()) {
                            escrever($textos["Nome"]);
                            $nome = readline("");
                            $arqueiro = new Arqueiro($nome, 1);
                            $personagemDAO->inserir($arqueiro);
                            $guilda->addPersonagem($arqueiro);
                            escrever($nome . $textos["AddSucesso"]);
                            sleep(1);
                        } else {
                            escrever($textos["AddFalho"]);
                            sleep(1);
                        }
                        break;
                    // MAGO
                    case '3':
                        if ($guilda->verificarLimite()) {
                            escrever($textos["Nome"]);
                            $nome = readline("");
                            $mago = new Mago($nome, 1);
                            $personagemDAO->inserir($mago);
                            $guilda->addPersonagem($mago);
                            escrever($nome . $textos["AddSucesso"]);
                            sleep(1);
                        } else {
                            escrever($textos["AddFalho"]);
                            sleep(1);
                        }
                        break;
                    // TREINAMENTO
                    case '4':
                        if ($guilda->getPersonagens() == null) {
                            escrever("Você ainda não possui nenhum personagem\nAdicione um personagem para treiná-lo\n");
                        } else {
                            echo "\n";
                            foreach ($guilda->getPersonagens() as $personagem) {
                                echo  $personagem->getId() . " - " . $personagem->getNome() . " nível: " . $personagem->getNivel() . "\n";
                            }
                            echo "\n";
                            escrever("Qual héroi deseja treinar? ");
                            $heroiTreino = readline("");
                            $encontrado = false;

                            foreach ($guilda->getPersonagens() as $personagem) {
                                if ($personagem->getId() == $heroiTreino) {
                                    $encontrado = true;
                                    if (in_array($personagem->getNome(), $treinados)) {
                                        escrever($personagem->getNome() . " já treinou");
                                    } else {
                                        array_push($treinados, $personagem->getNome());
                                        escrever($personagem->getNome() . $personagem->subirNivel());
                                        $personagemDAO->subirNivel($personagem);
                                    }
                                    break;
                                }
                            }
                            if (!$encontrado) {
                                escrever("Herói não encontrado");
                            }
                        }
                        echo "\n";
                        Enter();
                        break;
                    // SAIR
                    case '0':
                        limpar();
                        break;
                    // DEFAULT
                    default:
                        defaulte();
                        break;

                        // FIM MENU PERSONAGENS
                }
            } while ($opcao2 != 0);
            break;
        // LISTAR GUILDA
        case '2':
            $ListarPersonagens = $personagemDAO->listar();
            if ($guilda->getPersonagens() == null) {
                escrever("Nenhum personagem para listar \n");
            } else {
                foreach ($ListarPersonagens as $p) {
                    echo "\n" . $p . "\n";
                }
                echo "\n";
            }
            echo "\n";
            Enter();
            break;

        // PROCURAR PERSONAGEM
        case '3':
            if ($guilda->getPersonagens() == null) {
                escrever("Nenhum personagem para buscar \n");
            } else {
                $idPersonagem = readline("Qual o ID do personagem que deseja buscar? ");
                $buscarPersonagem = $personagemDAO->buscarPorId($idPersonagem);
                if ($buscarPersonagem == null) {
                    echo "\nID não existe \n";
                } else {
                    echo "\n" .  $buscarPersonagem . "\n";
                }
            }
            echo "\n";
            Enter();
            break;
        // EXCLUIR PERSONAGEM
        case '4':
            if ($guilda->getPersonagens() == null) {
                escrever("Nenhum personagem para excluir \n");
            } else {


                $idPersonagem = readline("Qual ID deseja excluir? ");
                $excluirPersonagem = $personagemDAO->buscarPorId($idPersonagem);
                if ($excluirPersonagem == null) {
                    echo "\nID não existe \n";
                } else {
                    $personagemDAO->excluirPorId($idPersonagem);
                    echo "\nPersonagem excluído\n";
                }
            }
            echo "\n";
            Enter();
            break;
        // GUILDAS INIMIGAS
        case '5':
            do {
                $menu = 4;
                limpar();
                menu($guilda, $menu, $GuildasInimigas);
                $opcao4 = readline("Opção: ");
                switch ($opcao4) {
                    case '1':
                        escrever("Qual Guilda deseja atacar? ");
                        $ataque = readline("");
                        switch ($ataque) {
                            case '1':
                                if (GanhouPerdeu($guilda, $GuildasInimigas[0], $personagemDAO)) {
                                    $treinados = [];
                                }
                                break;
                            case '2':
                                if (GanhouPerdeu($guilda, $GuildasInimigas[1], $personagemDAO )) {
                                    $treinados = [];
                                }
                                break;
                            case '3':
                                if (GanhouPerdeu($guilda, $GuildasInimigas[2], $personagemDAO)) {
                                    $treinados = [];
                                }
                                break;
                            default:
                                escrever("Guilda não existe ");
                                sleep(1);
                                limpar();
                                break;
                        }
                        break;
                    case '0':
                        limpar();
                        break;
                    default:
                        defaulte();
                        break;
                }
            } while ($opcao4 != 0);
            break;
        // CONFIGURAÇÕES
        case '6':
            do {
                // MENU DE CONFIGURAÇÕES
                $menu = 3;
                limpar();
                menu($guilda, $menu);
                $opcao3 = readline("Opção: ");
                switch ($opcao3) {
                    // REGRAS
                    case '1':
                        limpar();
                        echo $textos["livroDeRegras"];
                        Enter();
                        break;
                    // RECUPERAR DADOS
                    case '2':
                        if ($guilda->getPersonagens() == null) {
                            if (!$recuperou) {
                                $recuperou = true;
                                $personagensRecuperados = $personagemDAO->listar();
                                if ($personagensRecuperados == null) {
                                    escrever("Nenhum progresso encontrado\n");
                                    Enter();
                                } else {
                                    foreach ($personagensRecuperados as $recuperado) {
                                        $guilda->addPersonagem($recuperado);
                                    }
                                    $quantidade = count($guilda->getPersonagens());
                                    if ($quantidade <= 2) {
                                        $guilda->setNivelGuilda(1);
                                    } else if ($quantidade <= 4) {
                                        $guilda->setNivelGuilda(2);
                                    } else {
                                        $guilda->setNivelGuilda(3);
                                    }
                                    escrever("Dados recuperados!\n");
                                    Enter();
                                }
                            } else {
                                escrever("Você já recuperou seus dados\n");
                                Enter();
                            }
                        } else {
                            escrever("Não é mais possível recuperar os dados\nPois você já adicionou novos personagens");
                            Enter();
                        }
                        break;
                    // SAIR
                    case '0':
                        limpar();
                        break;
                    // DEFAULT
                    default:
                        defaulte();
                        break;
                        // FIM DO MENU CONFIGURAÇÕES
                }
            } while ($opcao3 != 0);
            break;
        // SAIR
        case '0':
            escrever("Saindo...");
            limpar();
            break;
        // DEFAULT
        default:
            defaulte();
            break;
            // FIM DO MENU PRINCIPAL
    }
} while ($opcao != 0);
