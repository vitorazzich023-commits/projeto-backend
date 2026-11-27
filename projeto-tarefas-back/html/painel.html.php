<?php
/*
 * html/painel.html.php — SÓ O HTML do painel (visual).
 * Recebe de painel.php: $tarefas (lista já filtrada e ordenada) e $filtro (texto).
 *
 * COMO A LISTA FUNCIONA (olhe o HTML abaixo junto com o painel.php):
 *   - O FILTRO (funcionalidade 5): um form com method="get". Ao clicar em
 *     "Filtrar", o navegador vai para painel.php?status=Pendente e o PHP
 *     devolve só as tarefas daquele status.
 *   - O BOTÃO CONCLUIR (funcionalidade 6): cada tarefa pendente tem um
 *     mini-formulário method="post" com um campo escondido (hidden) contendo
 *     o id da tarefa. O painel.php recebe esse POST e marca como 'Concluída'.
 *     O campo hidden é invisível na tela, mas vai junto no envio — é assim que
 *     o PHP sabe QUAL tarefa concluir.
 */
require __DIR__ . '/topo.html.php';
?>

<h1>Minhas tarefas</h1>

<div class="barra-acoes">
    <!-- FILTRO POR STATUS (funcionalidade 5): GET manda ?status=... pela URL -->
    <form method="get" action="painel.php" class="filtro">
        <label for="status">Filtrar por status:</label>
        <select name="status" id="status">
            <!-- "selected" deixa marcada a opção que está ativa agora ($filtro) -->
            <option value=""          <?= $filtro === ''          ? 'selected' : '' ?>>Todas</option>
            <option value="Pendente"  <?= $filtro === 'Pendente'  ? 'selected' : '' ?>>Pendente</option>
            <option value="Concluída" <?= $filtro === 'Concluída' ? 'selected' : '' ?>>Concluída</option>
        </select>
        <button type="submit" class="btn btn-secundario">Filtrar</button>
    </form>

    <a class="btn" href="nova_tarefa.php">+ Nova tarefa</a>
</div>

<section class="lista-tarefas">
    <?php if (empty($tarefas)): ?>
        <p class="vazio">Nenhuma tarefa encontrada. <a href="nova_tarefa.php">Crie a primeira!</a></p>
    <?php else: ?>
        <?php foreach ($tarefas as $tarefa): ?>
            <?php
                // Converte 'Alta'/'Média'/'Baixa' em 'prioridade-alta' etc. (classe CSS)
                $classe = 'prioridade-' . str_replace([' ', 'í'], ['-', 'i'], strtolower($tarefa['prioridade']));
                // Se estiver concluída, acrescenta a classe "concluida" (risca o título)
                if ($tarefa['status'] === 'Concluída') {
                    $classe .= ' concluida';
                }
                // Converte "2026-12-04" em "04/12/2026" para exibir bonito
                $data_bonita = date('d/m/Y', strtotime($tarefa['data_entrega']));
            ?>
            <article class="tarefa <?= e($classe) ?>">
                <div class="tarefa-info">
                    <!-- e() em TUDO que vem do usuário (proteção XSS) -->
                    <h2><?= e($tarefa['titulo']) ?></h2>
                    <p>
                        <?= e($tarefa['disciplina']) ?>
                        · Entrega: <?= e($data_bonita) ?>
                        · Prioridade: <?= e($tarefa['prioridade']) ?>
                        · Status: <?= e($tarefa['status']) ?>
                    </p>
                </div>

                <?php if ($tarefa['status'] === 'Pendente'): ?>
                    <!-- BOTÃO CONCLUIR (funcionalidade 6): mini-formulário POST.
                         O campo hidden carrega o id da tarefa (invisível na tela). -->
                    <form method="post" action="painel.php" class="form-concluir">
                        <input type="hidden" name="tarefa_id" value="<?= e($tarefa['id']) ?>">
                        <button type="submit" class="btn btn-concluir">Concluir</button>
                    </form>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/rodape.html.php'; ?>
