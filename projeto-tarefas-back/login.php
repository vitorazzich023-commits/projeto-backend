<?php
/*
 * login.php — SÓ A LÓGICA do login (funcionalidade 2 do escopo).
 * O HTML (formulário) está em html/login.html.php.
 *
 * Fluxo igual ao cadastro: GET mostra o form, POST confere os dados.
 */
require_once 'funcoes.php';

$erros = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    // Procura o usuário com esse e-mail no JSON.
    $usuarios = ler_json(ARQUIVO_USUARIOS);
    $encontrado = null;
    foreach ($usuarios as $u) {
        if (strtolower($u['email']) === strtolower($email)) {
            $encontrado = $u;
            break;
        }
    }

    // password_verify pega a senha digitada e compara com o HASH salvo.
    // Devolve true só se a senha for a mesma que gerou aquele hash.
    if ($encontrado !== null && password_verify($senha, $encontrado['senha'])) {

        // ---- LOGIN OK: cria a sessão ----
        // session_regenerate_id(true) troca o id da sessão por segurança
        // (impede um ataque chamado "session fixation"). Só precisa uma linha.
        session_regenerate_id(true);

        // O escopo manda guardar SÓ estas duas coisas na sessão.
        // Com elas, TODA página sabe quem está logado ($_SESSION['usuario_id']).
        $_SESSION['usuario_id']   = $encontrado['id'];
        $_SESSION['usuario_nome'] = $encontrado['nome'];

        redirecionar('painel.php');
    }

    // ---- LOGIN FALHOU ----
    // ATENÇÃO (requisito do escopo): UMA mensagem só para os dois casos.
    // Nunca diga "e-mail não existe" ou "senha errada" separado — isso ajudaria
    // um atacante a descobrir quais e-mails estão cadastrados no site.
    $erros[] = 'E-mail ou senha incorretos.';
}

$titulo_pagina = 'Login';
require 'html/login.html.php';
