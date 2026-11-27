document.addEventListener('DOMContentLoaded', function () {
    contadorTitulo();
    esconderAlertas();
    // TODO: quando eu fizer o painel, chamar filtrarTarefas() aqui também
});

function contadorTitulo() {
    var campo = document.getElementById('titulo');
    var contador = document.getElementById('contador-titulo');

    if (!campo || !contador) {
        return;
    }

    function atualizar() {
        var total = campo.value.length;
        contador.textContent = total + '/100';
        contador.classList.toggle('contador-excedido', total > 100);
    }

    atualizar();
    campo.addEventListener('input', atualizar);   
}

function esconderAlertas() {
    var alertas = document.querySelectorAll('.alerta-sucesso');

    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.classList.add('oculto');
        }, 4000);
    });
}
