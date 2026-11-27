<?php
/*
 * html/cadastro.html.php — SÓ O HTML do cadastro (visual).
 * Recebe de cadastro.php: $erros (lista), $nome, $email.
 * IMPORTANTE: os inputs têm name="nome", name="email" e name="senha" —
 * é pelo name que o PHP enxerga os dados no $_POST.
 */
require __DIR__ . '/topo.html.php';
?>

<section class="cartao cartao-estreito">
    <h1>Criar conta</h1>

    <?php if (!empty($erros)): ?>
        <!-- Bloco de erros: uma <li> para cada mensagem guardada em $erros -->
        <div class="alerta alerta-erro">
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- method="post" = envia os dados por POST para action="cadastro.php" -->
    <form method="post" action="cadastro.php" class="formulario">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="<?= e($nome) ?>" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="senha">Senha (mínimo 6 caracteres)</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit" class="btn">Cadastrar</button>
    </form>

    <p>Já tem conta? <a href="login.php">Entrar</a></p>
</section>

<?php require __DIR__ . '/rodape.html.php'; ?>
