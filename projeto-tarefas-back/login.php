<?php

require_once 'funcoes.php';

$erros = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $encontrado = null;
    foreach (ler_json(ARQUIVO_USUARIOS) as $usuario) {
        if (strtolower($usuario['email']) === strtolower($email)) {
            $encontrado = $usuario;
            break;
        }
    }

    if ($encontrado !== null && password_verify($senha, $encontrado['senha'])) {

        session_regenerate_id(true);

        $_SESSION['usuario_id']   = $encontrado['id'];
        $_SESSION['usuario_nome'] = $encontrado['nome'];

        // quando eu fizer o painel, trocar por redirecionar('painel.php').
        redirecionar('nova_tarefa.php');
    }

    $erros[] = 'E-mail ou senha incorretos.';
}

$flash = pegar_flash();

require 'html/login-html.php';
