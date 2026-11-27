<?php

session_start();

const ARQUIVO_USUARIOS = __DIR__ . '/dados/usuarios.json';
const ARQUIVO_TAREFAS  = __DIR__ . '/dados/tarefas.json';

function ler_json(string $arquivo): array
{
    if (!file_exists($arquivo)) {
        return [];
    }

    $texto = file_get_contents($arquivo);

    $dados = json_decode($texto, true);

    if (!is_array($dados)) {
        return [];
    }

    return $dados;
}

function salvar_json(string $arquivo, array $dados): void
{
    $texto = json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    file_put_contents($arquivo, $texto, LOCK_EX);
}

function e($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function redirecionar(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function definir_flash(string $tipo, string $mensagem): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

function pegar_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function tema_atual(): string
{
    $tema = $_COOKIE['tema'] ?? 'claro';
    return ($tema === 'escuro') ? 'escuro' : 'claro';
}
