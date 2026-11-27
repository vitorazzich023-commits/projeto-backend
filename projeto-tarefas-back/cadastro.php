<?php

require_once 'funcoes.php';

$erros = [];
$nome  = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '') {
        $erros[] = 'Informe seu nome.';
    }

    $email_valido = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

    if ($email === '') {
        $erros[] = 'Informe seu e-mail.';
    } elseif (!$email_valido) {
        $erros[] = 'O e-mail informado não é válido.';
    }

    if (mb_strlen($senha) < 6) {
        $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';
    }

    $usuarios = ler_json(ARQUIVO_USUARIOS);

    if ($email_valido) {
        foreach ($usuarios as $usuario) {
            if (strtolower($usuario['email']) === strtolower($email)) {
                $erros[] = 'Este e-mail já está cadastrado.';
                break;
            }
        }
    }

    if (empty($erros)) {
        $usuarios[] = [
            'id'    => uniqid(),
            'nome'  => $nome,
            'email' => strtolower($email),
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ];
        salvar_json(ARQUIVO_USUARIOS, $usuarios);

        definir_flash('sucesso', 'Cadastro realizado! Faça login.');
        redirecionar('login.php');
    }
}

require 'html/cadastro-html.php';
