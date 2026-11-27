<?php
/*
 * cadastro.php — SÓ A LÓGICA do cadastro (funcionalidade 1 do escopo).
 * O HTML (formulário) está em html/cadastro.html.php.
 *
 * COMO FUNCIONA (leia de cima para baixo, é o fluxo de TODO formulário do site):
 *   1. O usuário abre cadastro.php pelo navegador -> é um GET -> só mostra o formulário.
 *   2. Ele preenche e clica em "Cadastrar" -> o form envia POST para cadastro.php.
 *   3. ESTE arquivo roda de novo, agora vendo os dados em $_POST.
 *      - Se tiver erro   -> guarda as mensagens em $erros e mostra o form de novo.
 *      - Se estiver certo-> salva o usuário e manda para o login.
 */
require_once 'funcoes.php';

// Variáveis que o HTML usa para "lembrar" o que foi digitado (começam vazias).
$erros = [];
$nome  = '';
$email = '';

// $_SERVER['REQUEST_METHOD'] diz COMO a página foi chamada:
// 'GET'  = o usuário apenas abriu o link (mostrar o formulário)
// 'POST' = o formulário foi enviado (processar os dados)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pega o que veio do formulário. Os nomes 'nome', 'email', 'senha' são os
    // atributos name="..." dos inputs no HTML — o PHP só enxerga pelo name.
    // trim() tira espaços sobrando no começo/fim. O "?? ''" evita erro se o campo não vier.
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? ''; // senha NÃO leva trim (espaço pode ser da senha)

    // ---- VALIDAÇÕES (escopo: nome e e-mail obrigatórios, e-mail válido, senha mín. 6) ----

    if ($nome === '') {
        $erros[] = 'O nome é obrigatório.';
    }

    if ($email === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // filter_var com FILTER_VALIDATE_EMAIL devolve false se o formato não for de e-mail.
        $erros[] = 'Digite um e-mail válido.';
    }

    if (strlen($senha) < 6) {
        $erros[] = 'A senha precisa ter no mínimo 6 caracteres.';
    }

    // ---- VALIDAÇÃO: e-mail já cadastrado? (só continua se o e-mail for válido) ----
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $usuarios = ler_json(ARQUIVO_USUARIOS);
        foreach ($usuarios as $u) {
            // strtolower em AMBOS os lados: "Vitor@x.com" e "vitor@x.com" são o mesmo e-mail.
            if (strtolower($u['email']) === strtolower($email)) {
                $erros[] = 'Este e-mail já está cadastrado.';
                break; // achou um igual? para de procurar.
            }
        }
    }

    // ---- SE NÃO HOUVE NENHUM ERRO: SALVA E VAI PARA O LOGIN ----
    if (empty($erros)) {
        $usuarios[] = [
            'id'    => uniqid(),                                   // id único ex.: "674f1a2b3c4d5"
            'nome'  => $nome,
            'email' => strtolower($email),
            // password_hash transforma a senha em um HASH irreversível.
            // O escopo EXIGE isso: o banco nunca guarda a senha pura.
            // (Para conferir depois, o login usa password_verify.)
            'senha' => password_hash($senha, PASSWORD_DEFAULT),
        ];
        salvar_json(ARQUIVO_USUARIOS, $usuarios);

        definir_flash('sucesso', 'Cadastro realizado! Faça login.');
        redirecionar('login.php');
    }
    // Se HOUVE erros, não redirecionamos: o script cai lá embaixo e mostra o
    // formulário de novo, agora com $erros preenchidos e os campos "lembrados".
}

$titulo_pagina = 'Cadastro';
require 'html/cadastro.html.php';
