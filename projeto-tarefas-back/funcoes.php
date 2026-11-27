<?php
/*
 * funcoes.php
 * -----------------------------------------------------------------------------
 * ÚNICO arquivo de apoio. Toda página começa com:  require_once 'funcoes.php';
 *
 * Aqui ficam: a sessão, os caminhos dos JSON e as funções que várias páginas usam.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 *  COMO USAR ESTE ARQUIVO (leia antes de mexer):
 *  - A parte de cima (sessão e constantes) já está pronta, NÃO mude.
 *  - A parte "PRONTA" tem funções já feitas que você só VAI USAR nas páginas.
 *  - A parte "SUA" tem 2 funções com TODO: VOCÊ vai escrever o código delas.
 *    O passo a passo está comentado dentro de cada uma. Siga a ordem dos números.
 *  - Sem essas 2 funções, o site inteiro quebra (todo mundo lê e grava JSON).
 *    Então FAÇA ESTE ARQUIVO PRIMEIRO e teste com o cadastro (veja o GUIA.md).
 * ═══════════════════════════════════════════════════════════════════════════
 */

// session_start() TEM que ser a primeira coisa do arquivo, ANTES de qualquer
// echo/html. É ele que liga a "sessão": um armazenamento no servidor que
// reconhece o navegador do usuário entre uma página e outra.
// É assim que o site "lembra" quem está logado.
session_start();

// Onde ficam os "bancos de dados" (arquivos JSON).
// __DIR__ = a pasta onde ESTE arquivo (funcoes.php) está.
const ARQUIVO_USUARIOS = __DIR__ . '/dados/usuarios.json';
const ARQUIVO_TAREFAS  = __DIR__ . '/dados/tarefas.json';


/* =============================================================================
 * PARTE SUA (TODO) — COMECE POR AQUI, o resto do projeto depende disso
 * ========================================================================== */

/**
 * Lê um arquivo JSON e devolve um ARRAY PHP.
 *
 * Pense assim: os arquivos .json são o "banco de dados" em formato texto.
 * Sempre que o PHP precisa dos dados, ele LÊ o arquivo inteiro e transforma
 * em array. Quando termina de mexer, ele SALVA o arquivo inteiro de novo.
 *
 * ═══ PASSO A PASSO (escreva o código dentro do function, trocando os TODOs) ═══
 *
 * PASSO 1: Se o arquivo NÃO existir, devolva uma lista vazia.
 *          Dica: a função file_exists($arquivo) devolve true/false.
 *          Escreva:  if (!file_exists($arquivo)) { return []; }
 *
 * PASSO 2: Leia TODO o conteúdo do arquivo como texto.
 *          Dica: a função file_get_contents($arquivo) devolve o texto.
 *          Guarde numa variável, ex.:  $texto = file_get_contents($arquivo);
 *
 * PASSO 3: Transforme o texto JSON em array PHP.
 *          Dica: json_decode($texto, true) faz isso.
 *          O "true" no final é IMPORTANTE: sem ele devolve objetos; com ele
 *          devolve arrays simples (bem mais fáceis de usar). Guarde em $dados.
 *
 * PASSO 4: Se por algum motivo o arquivo estiver vazio/corrompido, o
 *          json_decode devolve null (não é array). Nesse caso devolva [].
 *          Dica: is_array($dados) pergunta "é um array?".
 *          Escreva:  if (!is_array($dados)) { return []; }
 *
 * PASSO 5: Se chegou até aqui, é porque está tudo certo: devolva $dados.
 */
function ler_json(string $arquivo): array
{
    // TODO 1: se o arquivo não existir, retorne []
    // TODO 2: $texto = leia o arquivo
    // TODO 3: $dados = json_decode($texto, true)
    // TODO 4: se $dados não for array, retorne []
    // TODO 5: retorne $dados
}

/**
 * Grava um array PHP em um arquivo JSON (por cima do que já existia).
 *
 * ═══ PASSO A PASSO ═══
 *
 * PASSO 1: Transforme o array em texto JSON.
 *          Dica: json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
 *          - JSON_PRETTY_PRINT   -> grava "bonitinho", com indentação
 *            (ótimo para você abrir o arquivo e estudar o conteúdo)
 *          - JSON_UNESCAPED_UNICODE -> grava acentos normalmente (Tarefa, não Tarefa)
 *          Guarde o resultado numa variável $texto.
 *
 * PASSO 2: Grave o texto no arquivo.
 *          Dica: file_put_contents($arquivo, $texto, LOCK_EX);
 *          O LOCK_EX trava o arquivo enquanto grava, para não corromper se
 *          duas requisições gravarem ao mesmo tempo.
 */
function salvar_json(string $arquivo, array $dados): void
{
    // TODO 1: $texto = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // TODO 2: file_put_contents($arquivo, $texto, LOCK_EX);
}


/* =============================================================================
 * PARTE PRONTA — não precisa mexer. Só saiba O QUE cada uma faz (cai na prova!)
 * ========================================================================== */

/** Escapa texto antes de mostrar no HTML. Use SEMPRE que for exibir algo
 *  que veio do usuário: <?= e($texto) ?>
 *  Por quê? Se o usuário digitar <script>... como título da tarefa, o e()
 *  transforma em texto inofensivo em vez de o navegador executar o código
 *  (proteção contra XSS). */
function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Vai para outra página e PARA a execução do script na hora (exit). */
function redirecionar(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/** Guarda uma mensagem para aparecer UMA única vez na próxima página.
 *  $tipo: 'erro' ou 'sucesso'. Ex.: depois de cadastrar, guardamos
 *  "Cadastro realizado! Faça login." e mandamos o usuário para o login.php —
 *  a mensagem aparece lá. */
function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

/** Lê e APAGA a mensagem guardada (o topo.php chama isso sozinho). */
function pegar_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/** Tema atual lido do cookie: 'claro' ou 'escuro' (qualquer outro valor vira 'claro'). */
function tema_atual(): string
{
    $tema = $_COOKIE['tema'] ?? 'claro';
    return ($tema === 'escuro') ? 'escuro' : 'claro';
}
