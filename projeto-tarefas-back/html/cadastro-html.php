<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Tarefas de Estudo</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<!-- html/topo-html.php-->
<body class="tema-claro">
<!-- tema-claro fixo // trocar pelo tema do cookie (tema.php) -->

<main class="conteudo">
    <section class="cartao cartao-estreito">
        <h1>Criar conta</h1>

        <?php
            if (!empty($erros)):
        ?>

        <div class="alerta alerta-erro">
                <ul>
                    <?php
                        foreach ($erros as $erro) {
                            echo "<li>" . e($erro) . "</li>";
                        }
                    ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="cadastro.php" class="formulario" novalidate>
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= e($nome) ?>">

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>">

            <label for="senha">Senha (mínimo 6 caracteres)</label>
            <input type="password" id="senha" name="senha">

            <button type="submit" class="btn">Cadastrar</button>
        </form>

        <p>Já tem conta? <a href="login.php">Entrar</a></p>
    </section>
</main>

<script src="js/app.js"></script>
</body>
</html>
