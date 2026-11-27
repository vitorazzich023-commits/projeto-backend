# Projeto final: lista de tarefas de estudo

Back-end I, php puro, dados em json. O escopo tá no pdf que entreguei.

## Como rodar

Copio a pasta pro htdocs do xampp, ligo o apache e abro:

http://localhost/projeto-tarefas-back/cadastro.php

(se a pasta tiver outro nome é só trocar na url)

A pasta `dados/` precisa deixar o php escrever nela, no windows normalmente já deixa.

## O que já tá pronto

- `funcoes.php`: ler_json, salvar_json e as funções pequenas (e, redirecionar, mensagem flash)
- `cadastro.php` e `html/cadastro.html.php`
- `login.php` e `html/login.html.php`
- `nova_tarefa.php` e `html/nova_tarefa.html.php`
- `css/style.css` e `js/app.js` (contador do título e o aviso verde que some sozinho)

O que dá pra testar hoje é cadastro, login e criar tarefa. Como o painel ainda não existe, o login manda direto pra `nova_tarefa.php`, e depois de salvar a tarefa ela volta pra mesma página com a mensagem verde. Os dois redirecionamentos têm um TODO nos arquivos pra trocar quando o painel existir.

Cada página tem dois arquivos: o `.php` na raiz só com a lógica e o `.html.php` dentro de `html/` só com o visual. O php faz a lógica e no final dá um require no html.

## Como testar o que já tem

- cadastro com tudo vazio, com e-mail inválido, com senha de menos de 6 letras e com um e-mail que já existe. cada um tem que mostrar o erro certo
- cadastro certo: vai pro login com a mensagem verde. aí abro `dados/usuarios.json` e a senha tem que aparecer como um monte de letra embaralhada (o hash), nunca a senha de verdade
- login com senha errada e com e-mail que não existe: tem que dar a mesma mensagem nos dois
- login certo: cai na nova tarefa e aparece "Logado como" com meu nome
- abrir `nova_tarefa.php` sem estar logado: tem que mandar pro login
- criar tarefa com título vazio, com mais de 100 letras, sem data e sem disciplina: cada um dá erro
- criar tarefa certa e abrir `dados/tarefas.json`: tem que ter o `usuario_id` meu e `"status": "Pendente"`

Ainda não tem logout, então pra testar o login de novo eu apago o cookie PHPSESSID (F12, Aplicativo, Cookies) ou abro uma aba anônima.

## O que falta fazer

Na ordem que eu pretendo fazer. Cada arquivo abaixo já tem um passo a passo nos comentários.

1. logout: `logout.php`, são duas linhas (esvaziar a $_SESSION e session_destroy)

2. painel: `painel.php` e `html/painel.html.php`. lista as tarefas só do usuário logado, ordenadas pela data de entrega, e tem o botão Concluir

3. concluir tarefa: faz parte do `painel.php`. tem que ser por POST, e a tarefa tem que existir e ser do usuário logado, senão mostra erro. isso não dá pra fazer só com js porque precisa gravar no json, então fica no php. o js só pode ajudar pedindo a confirmação

4. filtro por status: só em javascript, sem php e sem recarregar a página. o php manda todas as tarefas e o js esconde as que não batem. o roteiro tá em `js/app.js`, no fim do arquivo

5. topo e rodapé: criar `html/topo.html.php` e `html/rodape.html.php` e dar require neles nas views. hoje cada view tem o começo (doctype, head) e o fim (fechar body e html) escritos dentro dela, isso sai de lá e vai pro topo e pro rodapé. no topo vai ter:
   - o nome do site
   - se tá logado: "Olá, nome" (vem de `$_SESSION['usuario_nome']`), link pro painel, link pra nova tarefa e o Sair (aponta pro `logout.php`)
   - se não tá logado: links pra entrar e cadastrar
   - o botão de trocar o tema
   - a mensagem flash (pegar_flash), que hoje cada view mostra por conta própria, aí posso tirar de cada uma

6. tema claro/escuro: `tema.php`. tem que ser com cookie, não pode ser sessão nem localStorage. o escopo pede um cookie chamado `tema`, valor `claro` ou `escuro`, valendo 30 dias, e todas as páginas precisam ler ele pra aplicar o tema. o passo a passo (setcookie, validar o valor, voltar pra página de onde veio) tá no `tema.php`. a função `tema_atual()` do `funcoes.php` já lê o cookie, só falta trocar a classe fixa `tema-claro` do body pelo valor dela. o css já tem os dois temas prontos

7. quando o painel existir, trocar o `redirecionar('nova_tarefa.php')` do login e o da nova tarefa por `redirecionar('painel.php')`, e colocar o link de Cancelar na nova tarefa

## Checklist do escopo

- [x] 1. cadastro (nome, e-mail e senha obrigatórios, senha com password_hash)
- [x] 2. login (password_verify, sessão iniciada, mensagem de erro única)
- [ ] 3. painel restrito, só as tarefas do usuário, ordenadas por data
- [x] 4. criar tarefa (status começa Pendente)
- [ ] 5. consultar com filtro por status (em js)
- [ ] 6. concluir tarefa (POST, existe e é do usuário)
- [ ] 7. tema claro/escuro em cookie, 30 dias
- [ ] 8. logout
- [x] validações do cadastro: e-mail duplicado, formato do e-mail, senha mínima
- [x] validações da tarefa: título até 100 letras, data com checkdate, prioridade só Baixa, Média ou Alta
- [ ] validação do concluir (POST e dono da tarefa)
- [x] página restrita sem login manda pro login (só a nova tarefa por enquanto)

## Pra apresentação

Coisas que preciso saber explicar do que já tá pronto:

- por que guardo o hash da senha e não a senha (password_hash e password_verify)
- por que a mensagem do login é uma só pros dois erros
- o que a sessão guarda e como o php sabe quem tá logado (cookie PHPSESSID)
- por que valido no php mesmo o html tendo validação (o usuário pode burlar o html e o js)
- por que o e() em tudo que vem do usuário (XSS)
- por que depois de salvar eu redireciono em vez de mostrar a página direto (pra o F5 não reenviar o formulário)
- diferença entre GET e POST
- o ciclo do json: ler o arquivo, mexer no array, salvar o arquivo
