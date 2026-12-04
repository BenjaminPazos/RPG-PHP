<?php

require_once("modelo/Guilda.php");
require_once("modelo/Guerreiro.php");
require_once("modelo/Arqueiro.php");
require_once("modelo/Mago.php");
require_once("modelo/GuildaInimiga.php");
require_once("dao/PersonagemDAO.php");

// fazer o banco de dados
// listar, procurar por ID e excluir
// substituir busca por getNome por ID
// fazer a escolha das outras guildas 
// fazer o recuperar dados

// FUNÇÕES
function escrever(string $texto)
{
    foreach (str_split($texto) as $letra) {
        echo $letra;
        usleep(50000);
    }
}
function menu(Guilda $guilda, int $menu, array $GuildasInimigas = null, GuildaInimiga $GuildaInimiga = null)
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
function limpar()
{
    echo "\033[2J\033[3J\033[H";
}
function defaulte()
{
    escrever("Opção não existe...");
    sleep(1);
    limpar();
}
function Ataque(Guilda $guilda, GuildaInimiga $GuildaInimiga)
{
    escrever("O confronto irá começar...");
    sleep(1);
    $menu = 5;
    $batalha = true;
    $derrotados = [];
    $guilda->ObterVida();
    do {
        limpar();
        $guilda->ObterVida();
        menu($guilda, $menu, null, $GuildaInimiga);
        $opcao = readline("Opção: ");
        if ($opcao == 1) {
            limpar();
            foreach ($guilda->getPersonagens() as $personagem) {
                echo "[" . $personagem->getNome() . "] Nv." . $personagem->getNivel() . "\n";
                echo "Vida: " . $personagem->getVida() . "\n";
                echo "Ataque: " . $personagem->getAtaque() . "\n\n";
            }
            $ataqueHeroi = readline("Com qual personagem irá atacar? ");
            $encontrado = false;
            foreach ($guilda->getPersonagens() as $personagem) {
                if ($personagem->getNome() == $ataqueHeroi) {
                    $encontrado = true;
                    $danoCausado = $personagem->atacar();
                    $texto = "Ataque: " . $danoCausado . " " . $personagem->getCritico() . "\n";
                    escrever($texto);
                    readline("Pressione Enter para cotinuar");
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

            foreach ($guilda->getPersonagens() as $indice => $personagem) {
                $personagem->danoSofrido($GuildaInimiga->getDano());
                if ($personagem->getVida() == 0) {
                    $texto = $personagem->getNome() . " foi derrotado... \n";
                    escrever($texto);
                    $derrotados[] = $indice;
                }
            }
            foreach ($derrotados as $indice) {
                $guilda->removerPersonagem($indice);
            }
            readline("Pressioner Enter para a próxima rodada");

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
// FIM FUNÇÕES

// TEXTOS
$textos =
    [
        "livroDeRegras" => "\nREGRAS DA GUILDA\n\n" .
            "1. Só pode atacar guildas de nível igual ou inferior ao seu.\n" .
            "2. Cada personagem pode treinar apenas uma vez antes de cada ataque.\n" .
            "3. Após um ataque, o treinamento é liberado novamente.\n" .
            "4. Após cada ataque, todos os personagens ganham 1 nível.\n" .
            "5. O nível máximo dos personagens é 5.\n" .
            "6. O nível máximo da guilda é 3, a cada nível libera 2 espaços de personagens.\n\n",
        "Nome" => "Qual o nome do personagem? ",
        "AddSucesso" => " adicionado com sucesso!",
        "AddFalho" => "Limite de personagens atingido\nSuba o nível da Guilda para aumentalo"
    ];
// FIM TEXTOS

// GUILDAS INIMIGAS
$GuildasInimigas = [];
$InfoGuildasInm =
    [
        "Rastro" => ["forca" => 30, "vida" => 120, "dano" => 5],
        "Angico" => ["forca" => 55, "vida" => 250, "dano" => 18],
        "Grauna" => ["forca" => 80, "vida" => 400, "dano" => 25]
    ];
foreach ($InfoGuildasInm as $nome => $info) {
    $GuildasInimigas[] = new GuildaInimiga($nome, $info["forca"], $info["vida"], $info["dano"]);
}
// FIM GUILDAS INIMIGAS

// CODIGO PRINCIPAl
$personagemDAO = new PersonagemDAO();
$treinados = [];
// escrever("Olá, seja bem vindo ao Gold RPG \n");
// escrever("Qual é o nome de sua guilda? ");
$nomeGuilda = readline("R: ");
// escrever("Seja bem vindo ao mundo de RPG $nomeGuilda!");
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
                                echo  " - " . $personagem->getNome() . " nível: " . $personagem->getNivel() . "\n";
                            }
                            echo "\n";
                            escrever("Qual héroi deseja treinar? ");
                            $heroiTreino = readline("");
                            $encontrado = false;

                            foreach ($guilda->getPersonagens() as $personagem) {
                                if ($personagem->getNome() == $heroiTreino) {
                                    $encontrado = true;
                                    if (in_array($personagem->getNome(), $treinados)) {
                                        escrever($personagem->getNome() . " já treinou");
                                    } else {
                                        array_push($treinados, $personagem->getNome());
                                        escrever($personagem->getNome() . $personagem->subirNivel());

                                        //update


                                        

                                    }
                                    break;
                                }
                            }
                            if (!$encontrado) {
                                escrever("Herói não encontrado");
                            }
                        }
                        echo "\n";
                        readline("Pressione Enter para voltar ");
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
            if ($ListarPersonagens == null) {
                escrever("Nenhum personagem para listar \n");
            } else {
                foreach ($ListarPersonagens as $p) {
                    echo "\n" . $p . "\n";
                }
                echo "\n";
            }
            readline("Pressione Enter para voltar");
            break;

        // PROCURAR PERSONAGEM
        case '3':
            $idPersonagem = readline("Qual o ID do personagem que deseja buscar? ");
            $buscarPersonagem = $personagemDAO->buscarPorId($idPersonagem);
            if ($buscarPersonagem == null) {
                echo "\nID não existe \n";
            } else {
                echo "\n" .  $buscarPersonagem . "\n";
            }
            echo "\n";
            readline("Pressione Enter para voltar");
            break;
        // EXCLUIR PERSONAGEM
        case '4':
            $idPersonagem = readline("Qual ID deseja excluir? ");
            $excluirPersonagem = $personagemDAO->buscarPorId($idPersonagem);
            if ($excluirPersonagem == null) {
                echo "\nID não existe \n";
            } else {
                $personagemDAO->excluirPorId($idPersonagem);
                echo "\nPersonagem excluído\n";
            }
            readline("Pressione Enter para voltar");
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
                                if ($guilda->ObterForca() >= $GuildasInimigas[0]->getForca()) {
                                    $ganhouPerdeu = Ataque($guilda, $GuildasInimigas[0]);
                                    if ($ganhouPerdeu) {
                                        escrever("Você ganhou, seus personagens já podem treinar novamente\n");
                                        escrever($guilda->subirNivel());
                                        foreach ($guilda->getPersonagens() as $personagem) {
                                            $personagem->restaurarVida();
                                        }
                                        $treinados = [];
                                        readline("Pressione Enter para voltar ");
                                    } else {
                                        escrever("Você perdeu!");
                                        foreach ($guilda->getPersonagens() as $personagem) {
                                            $personagem->restaurarVida();
                                        }
                                    }
                                    readline("Pressione Enter para voltar ");
                                } else {
                                    escrever("Você ainda não possui força suficiente \n");
                                }
                                break;
                            case '2':
                                $ganhouPerdeu = Ataque($guilda, $GuildasInimigas[0]);
                                break;
                            case '3':
                                $ganhouPerdeu = Ataque($guilda, $GuildasInimigas[0]);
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
                        readline("Pressione Enter para voltar ");
                        break;
                    // RECUPERAR DADOS
                    case '2':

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
