<?php
// AINDA NÃO FEITO (funcionalidade 7 do escopo). troca entre tema claro e escuro.

require_once 'funcoes.php';

// IMPORTANTE: tem que ser com COOKIE (cookie "tema", valor claro ou escuro, 30 dias)
// TODO: gravar o cookie e voltar pra página anterior

redirecionar($_SERVER['HTTP_REFERER'] ?? 'login.php');
