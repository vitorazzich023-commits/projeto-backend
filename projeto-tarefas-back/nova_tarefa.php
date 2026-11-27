<?php
/*
 * nova_tarefa.php — SÓ A LÓGICA de criar tarefa (funcionalidade 4 do escopo).
 * O HTML (formulário) está em html/nova_tarefa.html.php e JÁ ESTÁ PRONTO.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 *  STATUS: VOCÊ VAI FAZER ESTE. É o arquivo mais trabalhoso, mas seguindo os
 *  passos com calma você consegue. Recomendo abrir o cadastro.php PRONTO
 *  do lado para ver como uma página de formulário pronta se parece.
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * ═══ PASSO A PASSO ═══
 *
 * ─────────────────────────── TODO 1 — PROTEGER A PÁGINA ───────────────────
 * Essa página é RESTRITA (só quem está logado cria tarefa).
 * Logo depois do require_once (que já está escrito), escreva:
 *
 *     if (!isset($_SESSION['usuario_id'])) {
 *         redirecionar('login.php');
 *     }
 *
 * Explicação: isset($_SESSION['usuario_id']) pergunta "existe um usuário
 * logado?". Se NÃO existir, redirecionar('login.php') manda a pessoa para o
 * login e PARA o script (o exit é dentro do redirecionar).
 * (É exatamente o mesmo bloco que está no topo do painel.php — olhe lá!)
 */
require_once 'funcoes.php';

// TODO 1: proteja a página aqui (3 linhas, modelo acima)

// Lista dos únicos valores de prioridade aceitos (validação 5 do escopo).
$prioridades  = ['Baixa', 'Média', 'Alta'];

// Variáveis que o HTML usa para "lembrar" o que foi digitado (começam vazias).
$erros        = [];
$titulo       = '';
$disciplina   = '';
$data_entrega = '';
$prioridade   = 'Média';

/*
 * ───────────────────── TODO 2 — PROCESSAR O FORMULÁRIO ────────────────────
 * A lógica é IGUALZINHA à do cadastro.php (que está pronto — use como modelo):
 *
 * PASSO A: Só processa se o formulário foi enviado. Escreva:
 *
 *     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *
 * PASSO B: Dentro desse if, pegue os 4 campos de $_POST com trim() e "?? ''":
 *          - $titulo       = trim($_POST['titulo'] ?? '');
 *          - $disciplina   = trim($_POST['disciplina'] ?? '');
 *          - $data_entrega = trim($_POST['data_entrega'] ?? '');
 *          - $prioridade   = $_POST['prioridade'] ?? '';
 *          (os nomes 'titulo', 'disciplina' etc. são os name="" do HTML)
 *
 * PASSO C: VALIDE, adicionando uma frase em $erros[] para cada problema.
 *          As 4 regras são do escopo:
 *
 *          1) Título é obrigatório:
 *                 if ($titulo === '') {
 *                     $erros[] = 'O título é obrigatório.';
 *                 }
 *
 *          2) Título com no MÁXIMO 100 caracteres. Use mb_strlen para contar:
 *                 $tamanho = function_exists('mb_strlen') ? mb_strlen($titulo) : strlen($titulo);
 *                 if ($tamanho > 100) {
 *                     $erros[] = 'O título pode ter no máximo 100 caracteres.';
 *                 }
 *             (o function_exists é plano B: se seu XAMPP não tiver a extensão
 *              mbstring, usa strlen normal. Aqui os dois contam igual.)
 *
 *          3) Data de entrega VÁLIDA, usando checkdate (regra do escopo!).
 *             O input type="date" manda a data como "2026-12-04" (ano-mês-dia).
 *             explode('-', $data_entrega) corta nos hífens e devolve
 *             [ano, mês, dia] — NESSA ORDEM. CUIDADO: o checkdate recebe
 *             (MÊS, DIA, ANO) — ordem diferente!
 *             Modelo:
 *                 $partes = explode('-', $data_entrega);
 *                 $data_ok = false;
 *                 if (count($partes) === 3) {
 *                     $ano = (int) $partes[0];
 *                     $mes = (int) $partes[1];
 *                     $dia = (int) $partes[2];
 *                     $data_ok = checkdate($mes, $dia, $ano);   // (MÊS, DIA, ANO)!
 *                 }
 *                 if (!$data_ok) {
 *                     $erros[] = 'A data de entrega é inválida.';
 *                 }
 *
 *          4) Prioridade tem que ser UMA das três da lista $prioridades
 *             (regra do escopo: só Baixa, Média ou Alta).
 *             O "?? ''" no PASSO B já deixa $prioridade como '' se não vier nada;
 *             agora teste com in_array (compara se está na lista):
 *                 if (!in_array($prioridade, $prioridades, true)) {
 *                     $erros[] = 'Escolha uma prioridade válida (Baixa, Média ou Alta).';
 *                 }
 *
 * PASSO D: SE NÃO HOUVE ERRO (empty($erros)), SALVE E REDIRECIONE.
 *          Modelo (igual ao cadastro):
 *
 *              if (empty($erros)) {
 *                  $tarefas = ler_json(ARQUIVO_TAREFAS);
 *                  $tarefas[] = [
 *                      'id'           => uniqid(),
 *                      'usuario_id'   => $_SESSION['usuario_id'], // só o dono logado cria
 *                      'titulo'       => $titulo,
 *                      'disciplina'   => $disciplina,
 *                      'data_entrega' => $data_entrega,
 *                      'prioridade'   => $prioridade,
 *                      'status'       => 'Pendente',  // o escopo: sempre começa Pendente
 *                  ];
 *                  salvar_json(ARQUIVO_TAREFAS, $tarefas);
 *                  definir_flash('sucesso', 'Tarefa criada!');
 *                  redirecionar('painel.php');
 *              }
 *
 *          Se HOUVE erros, não faça nada: o script cai lá embaixo, mostra o
 *          formulário de novo com os $erros e os campos "lembrados".
 */

// TODO 2: escreva aqui o if ($_SERVER['REQUEST_METHOD'] === 'POST') { ... }

$titulo_pagina = 'Nova tarefa';
require 'html/nova_tarefa.html.php';
