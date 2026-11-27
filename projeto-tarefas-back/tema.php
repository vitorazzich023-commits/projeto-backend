<?php
/*
 * tema.php — grava o cookie do tema (funcionalidade 7 do escopo). Sem HTML.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 *  STATUS: VOCÊ VAI FAZER ESTE (fácil: 4 linhas).
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * COMO FUNCIONA O FLUXO (leia com o topo.html.php aberto):
 *  1. O botão do menu do topo é um link para:  tema.php?tema=escuro
 *     (?tema=escuro são parâmetros GET -> chegam aqui em $_GET['tema'])
 *  2. ESTE arquivo pega o tema pedido, valida e grava no COOKIE do navegador.
 *  3. Volta para a página de onde o usuário veio.
 *  4. Toda página, ao carregar, lê o cookie (função tema_atual() no funcoes.php)
 *     e coloca <body class="tema-escuro"> — o CSS faz o resto.
 *
 * COOKIE vs SESSÃO (pergunta clássica da prova):
 *  - Sessão  -> fica no SERVIDOR, some quando o navegador fecha (ideal para login).
 *  - Cookie  -> fica no NAVEGADOR do usuário, com data de validade (ideal para
 *               preferências visuais como o tema). O escopo pede 30 dias.
 *
 * ═══ PASSO A PASSO ═══
 *
 * PASSO 1: Já está escrito embaixo: require_once 'funcoes.php';
 *
 * PASSO 2: Pegue o tema pedido na URL:  $_GET['tema'].
 *          Se não vier nada, o padrão é 'claro'. Use o "?? 'claro'".
 *          Escreva:  $tema = $_GET['tema'] ?? 'claro';
 *
 * PASSO 3: SEGURANÇA: só aceite 'claro' ou 'escuro'. Se vier qualquer outra
 *          coisa (alguém brincando com a URL), force 'claro'.
 *          Escreva algo como:
 *              if ($tema !== 'escuro' && $tema !== 'claro') {
 *                  $tema = 'claro';
 *              }
 *
 * PASSO 4: Grave o cookie por 30 dias:
 *              setcookie('tema', $tema, time() + 60 * 60 * 24 * 30, '/');
 *          - time() = agora, em segundos. Somamos 30 dias (60s * 60min * 24h * 30).
 *          - o '/' no final faz o cookie valer para TODAS as páginas do site.
 *
 * PASSO 5: Já está pronto embaixo: a volta para a página anterior.
 */
require_once 'funcoes.php';

// TODO 2: pegue o tema de $_GET (padrão 'claro')
// TODO 3: valide: se não for 'escuro' nem 'claro', force 'claro'
// TODO 4: setcookie('tema', $tema, time() + 60 * 60 * 24 * 30, '/');

// Volta para a página de onde o usuário veio.
// HTTP_REFERER é o endereço da página anterior (enviado pelo navegador).
// O "??" é o plano B: se o navegador não mandou, volta para o painel.
redirecionar($_SERVER['HTTP_REFERER'] ?? 'painel.php');
