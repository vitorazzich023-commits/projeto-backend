<?php
/*
 * html/nova_tarefa.html.php — SÓ O HTML do formulário de tarefa (visual).
 * Recebe de nova_tarefa.php: $erros, $titulo, $disciplina, $data_entrega,
 * $prioridade e $prioridades (lista com Baixa, Média, Alta).
 */
require __DIR__ . '/topo.html.php';

// Converte a prioridade em classe CSS: 'Alta' -> 'prioridade-alta', etc.
// strtolower deixa tudo minúsculo; str_replace troca espaço/acento por hífen.
function classe_prioridade(string $p): string
{
    $slug = str_replace([' ', 'í'], ['-', 'i'], strtolower($p));
    return 'prioridade-' . $slug;
}
?>

<section class="cartao cartao-estreito">
    <h1>Nova tarefa</h1>

    <?php if (!empty($erros)): ?>
        <div class="alerta alerta-erro">
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="nova_tarefa.php" class="formulario">
        <label for="titulo">Título</label>
        <!-- maxlength="100" é só o HTML ajudando; a validação de verdade é no PHP -->
        <input type="text" id="titulo" name="titulo" maxlength="100" value="<?= e($titulo) ?>" required>
        <!-- O JS escreve aqui o contador "12/100" (só conforto visual) -->
        <small id="contador-titulo"></small>

        <label for="disciplina">Disciplina</label>
        <input type="text" id="disciplina" name="disciplina" value="<?= e($disciplina) ?>" required>

        <label for="data_entrega">Data de entrega</label>
        <input type="date" id="data_entrega" name="data_entrega" value="<?= e($data_entrega) ?>" required>

        <label for="prioridade">Prioridade</label>
        <select id="prioridade" name="prioridade">
            <?php foreach ($prioridades as $p): ?>
                <!-- selected = deixa marcada a opção que estava escolhida (se houver erro no form) -->
                <option value="<?= e($p) ?>" <?= $p === $prioridade ? 'selected' : '' ?>><?= e($p) ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Salvar tarefa</button>
        <a class="btn btn-secundario" href="painel.php">Cancelar</a>
    </form>
</section>

<?php require __DIR__ . '/rodape.html.php'; ?>
