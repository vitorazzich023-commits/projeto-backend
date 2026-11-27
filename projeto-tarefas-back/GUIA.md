# GUIA — O caminho completo do que VOCÊ vai fazer (e o que já está pronto)

Leia este arquivo inteiro antes de começar. Ele diz exatamente o que você
implementa, em qual ordem, e como testar cada pedaço. Não precisa saber nada
de programação para começar — só saber copiar, salvar e atualizar o navegador.

═══════════════════════════════════════════════════════════════════════════════
## PARTE 0 — PREPARO (10 minutos, só na primeira vez)

1. Instale o **XAMPP** (google: "download xampp" -> apachefriends.org). Instale
   dando Next em tudo. Se o Windows perguntar sobre o Apache, permita.
2. Copie a pasta `projeto-tarefas-pra-montar` para `C:\xampp\htdocs\`
   (no final: `C:\xampp\htdocs\projeto-tarefas-pra-montar`)
3. Abra o **XAMPP Control Panel** e dê **Start** no **Apache** (não precisa MySQL).
4. Acesse: http://localhost/projeto-tarefas-pra-montar/login.php

> Toda vez que for mexer no projeto: abra o XAMPP, Start no Apache.
> Se não ligar, algum programa está usando a porta 80 (Skype, VMware...). Feche e tente de novo.

DICA DE OURO PARA ESTUDAR: abra a pasta do projeto no **VS Code**
(File -> Open Folder). Todo arquivo que você precisa mexer está comentado
com "TODO" e "PASSO A PASSO". Use Ctrl+F e procure por `TODO` no projeto
inteiro para ver tudo que falta fazer.

═══════════════════════════════════════════════════════════════════════════════
## PARTE 1 — O QUE JÁ ESTÁ PRONTO (só estude, não mexa)

| Arquivo | Status |
|---|---|
| `cadastro.php` | ✅ PRONTO (você disse à prof que já tinha feito) |
| `login.php` | ✅ PRONTO (idem) |
| `painel.php` | ✅ PRONTO (itens 5 e 6 do escopo estão aqui — estude!) |
| `html/*` (todas as telas) | ✅ PRONTO (front-end não precisa fazer) |
| `css/style.css` | ✅ PRONTO |
| `js/app.js` | ✅ PRONTO (só conforto visual, comentado linha a linha) |
| `funcoes.php` (metade) | ✅ sessão, e(), redirecionar, flash, tema — PRONTOS |

═══════════════════════════════════════════════════════════════════════════════
## PARTE 2 — O QUE VOCÊ VAI IMPLEMENTAR (sua parte)

### TAREFA 1: `funcoes.php` — as funções ler_json() e salvar_json()
**É A MAIS IMPORTANTE.** Sem elas, o site inteiro quebra (toda página lê e grava JSON).
Abra o arquivo e siga os PASSOS 1 a 5 (ler_json) e PASSOS 1 a 2 (salvar_json),
escritos como comentários dentro de cada função. São poucas linhas cada.

**COMO TESTAR:** com as duas funções prontas, abra
http://localhost/projeto-tarefas-pra-montar/cadastro.php e cadastre um usuário
(nome "Teste", email "teste@teste.com", senha "123456"). Se redirecionar para o
login com a mensagem verde "Cadastro realizado!", FUNCIONOU. Abra
`dados/usuarios.json` no VS Code e veja seu usuário lá dentro, com a senha como
um monte de letras aleatórias (o hash) — isso é o password_hash().

### TAREFA 2: `logout.php` — 2 linhas
Siga os PASSOS 2 e 3 escritos no arquivo ($_SESSION = [] e session_destroy()).

**COMO TESTAR:** logue no site, clique em "Sair" e depois tente abrir direto
http://localhost/projeto-tarefas-pra-montar/painel.php — você TEM que cair no
login. Se cair, a sessão foi destruída de verdade.

### TAREFA 3: `tema.php` — 4 linhas
Siga os PASSOS 2, 3 e 4 escritos no arquivo (pegar o tema da URL, validar,
setcookie com 30 dias).

**COMO TESTAR:** logue e clique no botão 🌙 no topo. A página fica escura e,
ao atualizar (F5), CONTINUA escura (o cookie guardou). Volte clicando em ☀️.
Se funcionar, o cookie de 30 dias está gravando certo.

### TAREFA 4: `nova_tarefa.php` — a página mais trabalhosa (sua)
Siga TODO 1 (proteger a página — copie o modelo do topo do painel.php) e
TODO 2 (PASSOS A, B, C, D — o arquivo tem TODO comentado, e o cadastro.php
pronto serve de modelo para o formato).

**COMO TESTAR:** logue, crie 3 tarefas com datas e prioridades diferentes.
Teste também os erros: título vazio, data inválida (tente burlar o calendário
do navegador). As mensagens de erro têm que aparecer.

═══════════════════════════════════════════════════════════════════════════════
## PARTE 3 — TESTE FINAL DO FLUXO INTEIRO (na ordem)

1. Cadastre dois usuários diferentes.
2. Logue com o usuário 1, crie 2 tarefas, conclua 1.
3. Logue com o usuário 2 (faça logout e entre de novo) e confira: ele NÃO vê
   as tarefas do usuário 1. Crie 1 tarefa para ele.
4. Filtre por "Pendente" e por "Concluída" — olhe a URL mudando (?status=...).
5. Troque o tema, saia, volte — o tema continuou salvo.

═══════════════════════════════════════════════════════════════════════════════
## PARTE 4 — O QUE FALAR NA APRESENTAÇÃO (guarde estas frases)

Você disse à professora que login e cadastro já estavam prontos e que ia
tentar os itens 5 e 6 em JS. Estude os arquivos prontos com essas falas:

### Login e cadastro (você "já tinha feito")
- **Cadastro**: "O cadastro valida nome, e-mail e senha no servidor. A senha
  nunca é salva em texto puro — uso password_hash(), que gera um hash
  irreversível. Na hora de logar, o password_verify() confere a senha digitada
  contra o hash. Também bloqueio e-mail duplicado comparando com strtolower
  dos dois lados."
- **Login**: "O login procura o usuário pelo e-mail e confere a senha com
  password_verify(). Se der certo, gravo usuario_id e usuario_nome na SESSÃO
  — é assim que o site inteiro sabe quem está logado. Se der errado, mostro
  UMA mensagem só ('E-mail ou senha incorretos'), sem dizer qual dos dois
  errou — isso é exigência do escopo e impede que descubram e-mails cadastrados."

### Item 5 — Filtro por status (está no painel.php, estude-o)
"O filtro é um formulário com method='get'. Ao clicar em Filtrar, o navegador
vai para painel.php?status=Pendente. No PHP eu pego esse valor com
$_GET['status'], valido se é um status permitido e, no foreach, só adiciono à
lista as tarefas com aquele status. Usei GET porque filtrar só CONSULTA dados,
não altera nada."

### Item 6 — Marcar como concluída (está no painel.php, estude-o)
"Cada tarefa pendente tem um mini-formulário com method='post' e um campo
hidden com o id da tarefa — o hidden é invisível na tela mas viaja no envio.
O painel.php recebe o POST, procura a tarefa pelo id e confere se ela pertence
ao usuário logado antes de mudar o status para 'Concluída'. Exigir POST é
requisito do escopo: toda ALTERAÇÃO de dados vai por POST. E o JavaScript?
Ele só faz a caixinha 'Marcar esta tarefa como concluída? OK/Cancelar' — se
desligar o JS, tudo continua funcionando, porque a lógica é toda no PHP."

### Sessão vs Cookie (se ela perguntar)
"A sessão fica no servidor e guarda quem está logado — some quando fecha o
navegador. O cookie fica no navegador do usuário e guarda só a preferência de
tema, com validade de 30 dias como o escopo pede. Dado sensível nunca vai em
cookie."

### Páginas restritas (se ela perguntar)
"Painel e nova_tarefa começam testando isset($_SESSION['usuario_id']). Se não
tem ninguém logado, redireciono para o login. Por isso abrir painel.php
direto pela URL sem logar cai no login."

═══════════════════════════════════════════════════════════════════════════════
## PARTE 5 — CHECKLIST DO ESCOPO (conferir antes de entregar)

- [ ] 1. Cadastro: nome, e-mail e senha obrigatórios; senha salva com password_hash
- [ ] 2. Login: password_verify; sessão iniciada; erro genérico único
- [ ] 3. Painel restrito: só tarefas do usuário logado, ordenadas por entrega
- [ ] 4. Criar tarefa: título, disciplina, data, prioridade; status começa Pendente
- [ ] 5. Consultar com filtro por status
- [ ] 6. Concluir: por POST; tarefa existe e é do usuário logado
- [ ] 7. Tema claro/escuro em cookie, 30 dias
- [ ] 8. Logout encerra a sessão
- [ ] Validações: e-mail duplicado bloqueado, título máx 100, data com
      checkdate, prioridade só Baixa/Média/Alta
- [ ] Página restrita sem login redireciona para o login
