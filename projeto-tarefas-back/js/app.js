/*
 * js/app.js
 * -----------------------------------------------------------------------------
 * JavaScript do navegador (carregado em TODAS as páginas pelo cabeçalho, com "defer").
 *
 * LEIA COM ATENÇÃO — ISSO RESPONDE SUA DÚVIDA DOS ITENS 5 E 6 DO ESCOPO:
 *   O JS aqui é só CONFORTO para o usuário. NADA do que o escopo pede
 *   (filtro, concluir, validações) depende de JS — tudo isso já foi feito em PHP.
 *   A validação que VALE é a do PHP, porque o usuário pode desligar o JS.
 *
 * O QUE CADA FUNÇÃO FAZ AQUI:
 *   1. contadorTitulo()     -> escreve "12/100" embaixo do campo título, ao vivo.
 *   2. confirmarConclusao() -> abre a caixinha "Marcar esta tarefa como concluída?
 *                              OK/Cancelar" quando você clica em Concluir.
 *   3. esconderAlertas()    -> some com mensagens de SUCESSO depois de 4 segundos.
 *
 * Como cada página só tem alguns elementos, SEMPRE confira se o elemento existe
 * (if (elemento) { ... }) antes de usar, senão dá erro nas páginas que não têm ele.
 * -----------------------------------------------------------------------------
 */

// DOMContentLoaded = "quando o HTML terminar de carregar, rode estas 3 funções"
document.addEventListener('DOMContentLoaded', function () {
    contadorTitulo();
    confirmarConclusao();
    esconderAlertas();
});

/*
 * 1. Contador de caracteres do título (só existe na página nova_tarefa.php).
 *
 * Como funciona, em português:
 *   - document.getElementById('titulo')   -> pega a caixa de texto do título
 *   - document.getElementById('contador-titulo') -> pega o <small> embaixo dela
 *   - escreve "0/100"; e toda vez que a pessoa digita (evento 'input'), atualiza.
 */
function contadorTitulo() {
    var input = document.getElementById('titulo');            // a caixa de texto
    var contador = document.getElementById('contador-titulo'); // o <small> embaixo

    if (input && contador) { // só roda se os dois existirem (estamos na página certa)
        // função que atualiza o texto do contador
        var atualizar = function () {
            contador.textContent = input.value.length + '/100';
        };
        atualizar(); // escreve já de início (0/100)
        input.addEventListener('input', atualizar); // e repete a cada tecla
    }
}

/*
 * 2. Confirmação ao clicar em "Concluir" (só existe no painel.php).
 *
 * Como funciona, em português:
 *   - document.querySelectorAll('.form-concluir') -> pega TODOS os mini-formulários
 *     de concluir (cada tarefa pendente tem um)
 *   - em cada um, escuta o evento 'submit' (o envio do formulário)
 *   - confirm() abre a caixinha OK/Cancelar do navegador
 *   - se a pessoa clicar em Cancelar, evento.preventDefault() BLOQUEIA o envio
 *     (a tarefa não é concluída). Se clicar em OK, o formulário envia normal
 *     e o PHP faz o trabalho de verdade.
 */
function confirmarConclusao() {
    var formularios = document.querySelectorAll('.form-concluir');

    formularios.forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!confirm('Marcar esta tarefa como concluída?')) {
                evento.preventDefault(); // cancelou -> não envia o formulário
            }
        });
    });
}

/*
 * 3. Esconder alertas de SUCESSO depois de ~4 segundos.
 *    (Não escondo os de erro: o usuário precisa ler o que errou.)
 */
function esconderAlertas() {
    var alertas = document.querySelectorAll('.alerta-sucesso');

    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.style.display = 'none'; // some com o aviso depois de 4s
        }, 4000);
    });
}
