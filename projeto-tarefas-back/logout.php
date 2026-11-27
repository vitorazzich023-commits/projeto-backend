<?php
/*
 * logout.php — encerra a sessão (funcionalidade 8 do escopo). Sem HTML.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 *  STATUS: VOCÊ VAI FAZER ESTE (é o mais fácil do projeto — 2 linhas!).
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * COMO FUNCIONA O RACIOCÍNIO:
 *  O login guardou os dados na $_SESSION. Para "deslogar", a gente faz o
 *  contrário: ESVAZIA a sessão e DESTRÓI ela no servidor. Depois manda a
 *  pessoa para o login.
 *
 * ═══ PASSO A PASSO ═══
 *
 * PASSO 1: Esse arquivo precisa das funções e da sessão já iniciada.
 *          A primeira linha (já está escrita embaixo) faz isso:
 *              require_once 'funcoes.php';
 *
 * PASSO 2: Esvazie a sessão: atribua um array vazio à variável $_SESSION.
 *          Escreva:  $_SESSION = [];
 *          (com isso, usuario_id e usuario_nome somem -> a pessoa não está
 *           mais logada para as páginas restritas)
 *
 * PASSO 3: Destrua a sessão no servidor. A função se chama session_destroy();
 *          (não precisa guardar resultado, só chamar ela)
 *
 * PASSO 4: Já está pronto no fim do arquivo: redirecionar('login.php');
 *          Isso manda a pessoa para o login e para o script.
 */
require_once 'funcoes.php';

// TODO 2: esvazie a sessão aqui
// TODO 3: destrua a sessão aqui

redirecionar('login.php');
