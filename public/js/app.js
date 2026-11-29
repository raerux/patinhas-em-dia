// Patinhas em Dia — comportamentos simples, sem dependências.
// Sem JavaScript, tudo continua funcionando: os campos extras apenas ficam sempre visíveis.

(function () {
  function valorAtual(form, nome) {
    var marcado = form.querySelector('[name="' + nome + '"]:checked');
    if (marcado) return marcado.value;
    var select = form.querySelector('select[name="' + nome + '"]');
    return select ? select.value : '';
  }

  // Mostra campos que dependem de outro campo. Ex.: data-depende="tipo:peso" ou "recorrencia:diaria,semanal".
  function atualizar(form) {
    form.querySelectorAll('[data-depende]').forEach(function (bloco) {
      var partes = bloco.getAttribute('data-depende').split(':');
      var mostrar = partes[1].split(',').indexOf(valorAtual(form, partes[0])) !== -1;
      bloco.hidden = !mostrar;
    });
  }

  document.querySelectorAll('form').forEach(function (form) {
    if (!form.querySelector('[data-depende]')) return;
    atualizar(form);
    form.addEventListener('change', function () { atualizar(form); });
  });

  // Pede confirmação antes de ações destrutivas: <form data-confirmar="Excluir este registro?">.
  document.addEventListener('submit', function (evento) {
    var mensagem = evento.target.getAttribute('data-confirmar');
    if (mensagem && !window.confirm(mensagem)) evento.preventDefault();
  });
})();
