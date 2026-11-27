<?php
/*
 * html/login.html.php — SÓ O HTML do login (visual).
 * Recebe de login.php: $erros (lista), $email.
 */
require __DIR__ . '/topo.html.php';
?>

<section class="cartao cartao-estreito">
    <h1>Entrar</h1>

    <?php if (!empty($erros)): ?>
        <div class="alerta alerta-erro">
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php" class="formulario">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" required>

        <button type="submit" class="btn">Entrar</button>
    </form>

    <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
</section>

<?php require __DIR__ . '/rodape.html.php'; ?>
