// Mostrar/ocultar senha.
// Uso no HTML: <button type="button" data-ver-senha="id_do_campo">Mostrar</button>
document.querySelectorAll('[data-ver-senha]').forEach(function (botao) {
  var campo = document.getElementById(botao.dataset.verSenha);
  if (!campo) return;
  botao.addEventListener('click', function () {
    var mostrar = campo.type === 'password';
    campo.type = mostrar ? 'text' : 'password';
    botao.textContent = mostrar ? 'Ocultar' : 'Mostrar';
    botao.setAttribute('aria-pressed', mostrar);
  });
});
