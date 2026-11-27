<?php
/*
 * html/topo.html.php — começo do HTML, igual em todas as páginas.
 * Cada arquivo de HTML começa chamando este (e termina chamando o rodape.html.php).
 * Espera a variável $titulo_pagina (definida na página .php antes do require).
 */
$tema = tema_atual();                                   // 'claro' ou 'escuro' (lê o cookie)
$proximo_tema = ($tema === 'claro') ? 'escuro' : 'claro'; // o botão troca para o outro
$logado = isset($_SESSION['usuario_id']);               // está logado? muda o menu
$flash = pegar_flash();                                 // mensagem de uma vez só
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo_pagina ?? 'Tarefas de Estudo') ?> | Tarefas de Estudo</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- defer = o JS só roda depois que o HTML carregar (evita erros) -->
    <script src="js/app.js" defer></script>
</head>
<!-- O PHP escolhe a classe do tema lendo o cookie. O CSS usa essa classe. -->
<body class="tema-<?= e($tema) ?>">

<header class="topo">
    <a class="logo" href="painel.php">📚 Tarefas de Estudo</a>
    <nav class="menu">
        <?php if ($logado): ?>
            <!-- Menu de quem ESTÁ logado: mostra o nome (sessão) e as páginas restritas -->
            <span class="saudacao">Olá, <?= e($_SESSION['usuario_nome'] ?? '') ?></span>
            <a href="painel.php">Painel</a>
            <a href="nova_tarefa.php">Nova tarefa</a>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <!-- Menu de quem NÃO está logado: só entrar/cadastrar -->
            <a href="login.php">Entrar</a>
            <a href="cadastro.php">Cadastrar</a>
        <?php endif; ?>
        <!-- Botão de tema: vai em tema.php?tema=... que grava o cookie e volta -->
        <a class="btn-tema" href="tema.php?tema=<?= e($proximo_tema) ?>">
            <?= $tema === 'claro' ? '🌙 Escuro' : '☀️ Claro' ?>
        </a>
    </nav>
</header>

<main class="conteudo">
<?php if ($flash): ?>
    <!-- Mensagem flash (sucesso ou erro), aparece UMA vez e some ao recarregar -->
    <div class="alerta alerta-<?= e($flash['tipo']) ?>"><?= e($flash['mensagem']) ?></div>
<?php endif; ?>
