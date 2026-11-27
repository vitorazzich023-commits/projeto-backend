<?php
/*
 * painel.php — SÓ A LÓGICA do painel (funcionalidades 3, 5 e 6 do escopo).
 * O HTML (a lista) está em html/painel.html.php.
 *
 * ═══════════════════════════════════════════════════════════════════════════
 *  STATUS: ESTE ARQUIVO ESTÁ PRONTO (eu fiz os itens 5 e 6 que você prometeu
 *  tentar em JS — na verdade eles são PHP, e o JS só ajuda na confirmação).
 *  ESTUDE os comentários: lá embaixo tem "O QUE FALAR" para a apresentação.
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * ESTE ARQUIVO faz 3 coisas:
 *   A) Proteger a página (só quem está logado entra)          -> funcionalidade 3
 *   B) Receber o POST do botão "Concluir"                     -> funcionalidade 6
 *   C) Montar a lista de tarefas (com filtro por status)      -> funcionalidades 3 e 5
 */
require_once 'funcoes.php';

// A) PROTEÇÃO: quem não está logado é redirecionado para o login.
// isset($_SESSION['usuario_id']) pergunta "existe um usuário logado?".
if (!isset($_SESSION['usuario_id'])) {
    redirecionar('login.php');
}

// B) CONCLUIR TAREFA — funcionalidade 6 do escopo.
// O botão "Concluir" de cada tarefa é um MINI-FORMULÁRIO que envia POST para
// painel.php com o id da tarefa num campo hidden. Aqui a gente processa isso.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // O escopo exige: a requisição DEVE ser por POST. Como só entra neste bloco
    // quando é POST, isso já está garantido.

    $id = $_POST['tarefa_id'] ?? '';
    $tarefas = ler_json(ARQUIVO_TAREFAS);

    $achou = false;
    foreach ($tarefas as &$t) {
        // Só conclui se a tarefa EXISTIR e PERTENCER ao usuário logado
        // (requisito do escopo — ninguém conclui a tarefa dos outros).
        if ($t['id'] === $id && $t['usuario_id'] === $_SESSION['usuario_id']) {
            $t['status'] = 'Concluída';
            $achou = true;
            break;
        }
    }
    unset($t); // boa prática: "soltar" a referência depois de um foreach com &

    if ($achou) {
        salvar_json(ARQUIVO_TAREFAS, $tarefas);
        definir_flash('sucesso', 'Tarefa concluída!');
    } else {
        // Tarefa não existe ou não é sua -> mensagem de erro (requisito do escopo).
        definir_flash('erro', 'Tarefa não encontrada.');
    }

    // Redireciona para o próprio painel (sem POST). Isso evita que, ao
    // atualizar a página (F5), o navegador reenvie o formulário e conclua de novo.
    redirecionar('painel.php');
}

// C) MONTAR A LISTA — funcionalidades 3 e 5 do escopo.

// FILTRO (funcionalidade 5): vem pela URL, ex.: painel.php?status=Pendente
// ($_GET = parâmetros que aparecem depois do "?" na URL.)
// Só aceito '' (todas), 'Pendente' ou 'Concluída'. Qualquer outra coisa vira ''.
$filtro = $_GET['status'] ?? '';
if (!in_array($filtro, ['', 'Pendente', 'Concluída'], true)) {
    $filtro = '';
}

// Pega todas as tarefas e filtra: somente as do usuário logado
// (requisito do escopo: cada usuário vê SOMENTE as próprias tarefas).
$tarefas = [];
foreach (ler_json(ARQUIVO_TAREFAS) as $t) {
    if ($t['usuario_id'] === $_SESSION['usuario_id']) {
        // Se um filtro foi escolhido, pega só as tarefas com aquele status.
        if ($filtro === '' || $t['status'] === $filtro) {
            $tarefas[] = $t;
        }
    }
}

// Ordenar por data de entrega (funcionalidade 3): a mais próxima primeiro.
// usort = "ordena este array usando esta função de comparação".
// strcmp($a, $b) compara dois textos. Datas em formato "2026-12-04" viram texto
// comparável: "2026-12-04" < "2026-12-05" funciona direitinho.
usort($tarefas, function ($a, $b) {
    return strcmp($a['data_entrega'], $b['data_entrega']);
});

$titulo_pagina = 'Painel';
require 'html/painel.html.php';

/*
 * ═══════════════════════════════════════════════════════════════════════════
 *  O QUE FALAR (itens 5 e 6 — você disse que ia tentar em JS)
 * ═══════════════════════════════════════════════════════════════════════════
 *
 * ITEM 5 — FILTRO POR STATUS:
 *   "O filtro é um formulário com method='get'. Quando a pessoa escolhe o status
 *    e clica em Filtrar, o navegador vai para painel.php?status=Pendente.
 *    Aqui no PHP eu pego esse valor com $_GET['status'], valido se é um status
 *    permitido e, no foreach, só coloco na lista as tarefas com aquele status.
 *    Usei GET e não POST porque filtrar não altera nada — só consulta."
 *
 * ITEM 6 — MARCAR COMO CONCLUÍDA:
 *   "Cada tarefa pendente tem um mini-formulário com method='post' e um campo
 *    escondido (hidden) com o id da tarefa. O hidden é invisível na tela, mas
 *    viaja junto no envio. O painel.php recebe o POST, procura a tarefa pelo id,
 *    confere se ela pertence ao usuário logado e muda o status para 'Concluída'.
 *    Exigir POST é requisito do escopo: alteração de dados sempre por POST.
 *    O JavaScript só faz a caixinha de confirmação — se desligar o JS, continua
 *    funcionando, porque a lógica está toda no PHP."
 * ═══════════════════════════════════════════════════════════════════════════
 */
