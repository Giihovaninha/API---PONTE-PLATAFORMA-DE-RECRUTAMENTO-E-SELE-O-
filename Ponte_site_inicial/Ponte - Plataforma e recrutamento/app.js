/* Ponte – comportamento das páginas (login, cadastro, buscas, formulários) */
(function () {
  var role = 'c';
  try { role = sessionStorage.getItem('ponte-role') || 'c'; } catch (e) {}
  function setRole(r) { role = r; try { sessionStorage.setItem('ponte-role', r); } catch (e) {} }
  function msg(t) { var m = document.getElementById('fm'); if (m) m.innerHTML = '<div class="msg">' + t + '</div>'; }

  // Alternar Candidato / Empresa (login e cadastro)
  document.querySelectorAll('[data-acc]').forEach(function (b) {
    b.addEventListener('click', function () {
      setRole(b.dataset.acc);
      document.querySelectorAll('[data-acc]').forEach(function (x) { x.classList.toggle('on', x === b); });
      document.querySelectorAll('[data-for]').forEach(function (d) { d.hidden = d.dataset.for !== role; });
    });
  });

  // Esqueci a senha
  var fg = document.querySelector('[data-forgot]');
  if (fg) fg.addEventListener('click', function () { msg('Enviamos um link de redefinição de senha para o seu e-mail.'); });

  // Formulários
  document.querySelectorAll('form[data-f]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var k = f.dataset.f;
      if (k === 'login') location.href = role === 'c' ? 'perfil.html' : 'e-perfil.html';
      else if (k === 'cad') {
        var p = f.querySelectorAll('input[type=password]');
        if (p[0].value !== p[1].value) return msg('As senhas não coincidem.');
        location.href = 'login.html';
      }
      else if (k === 'save') location.href = f.dataset.back + '.html';
      else if (k === 'vaga') location.href = 'e-vagas.html';
    });
  });

  // Candidatar-se
  document.querySelectorAll('[data-apply]').forEach(function (b) {
    b.addEventListener('click', function () {
      var s = document.createElement('span');
      s.className = 'st'; s.textContent = 'Candidatura enviada';
      b.replaceWith(s);
    });
  });

  // Busca de vagas
  var q = document.getElementById('q');
  if (q) q.addEventListener('input', function () {
    var s = q.value.toLowerCase();
    document.querySelectorAll('#list [data-q]').forEach(function (c) { c.hidden = c.dataset.q.indexOf(s) < 0; });
  });

  // Tema claro/escuro
  var t = document.getElementById('theme');
  if (t) t.addEventListener('click', function () {
    var r = document.documentElement;
    r.dataset.theme = getComputedStyle(r).colorScheme === 'dark' ? 'light' : 'dark';
  });
})();
