<?php

require_once 'funcoes.php';

if (!isset($_SESSION['usuario_id'])) {
    redirecionar('login.php');
}

$prioridades = ['Baixa', 'Média', 'Alta'];

$erros        = [];
$titulo       = '';
$disciplina   = '';
$data_entrega = '';
$prioridade   = 'Média';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titulo       = trim($_POST['titulo'] ?? '');
    $disciplina   = trim($_POST['disciplina'] ?? '');
    $data_entrega = trim($_POST['data_entrega'] ?? '');
    $prioridade   = $_POST['prioridade'] ?? '';

    if ($titulo === '') {
        $erros[] = 'O título é obrigatório.';
    } elseif (mb_strlen($titulo) > 100) {
        $erros[] = 'O título pode ter no máximo 100 caracteres.';
    }

    if ($disciplina === '') {
        $erros[] = 'Informe a disciplina.';
    }

    $data_ok = false;
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $data_entrega) === 1) {
        $partes = explode('-', $data_entrega);
        $data_ok = checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0]);
    }
    if (!$data_ok) {
        $erros[] = 'A data de entrega é inválida.';
    }

    if (!in_array($prioridade, $prioridades, true)) {
        $erros[] = 'Escolha uma prioridade válida (Baixa, Média ou Alta).';
    }

    if (empty($erros)) {
        $tarefas = ler_json(ARQUIVO_TAREFAS);
        $tarefas[] = [
            'id'           => uniqid(),
            'usuario_id'   => $_SESSION['usuario_id'],
            'titulo'       => $titulo,
            'disciplina'   => $disciplina,
            'data_entrega' => $data_entrega,
            'prioridade'   => $prioridade,
            'status'       => 'Pendente',
        ];
        salvar_json(ARQUIVO_TAREFAS, $tarefas);

        // TODO: quando o painel existir, mandar pra redirecionar('painel.php')
        definir_flash('sucesso', 'Tarefa criada!');
        redirecionar('nova_tarefa.php');
    }
}

$flash = pegar_flash();

require 'html/nova_tarefa-html.php';
