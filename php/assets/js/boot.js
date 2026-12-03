/* Roda antes da primeira pintura: marca que há JS e escolhe o tema (sem "piscar").
   Fica em arquivo próprio para o site não precisar de nenhum script inline (CSP). */
(function () {
  var d = document.documentElement;
  d.classList.add('js');

  var C = window.SYNTRA_CONFIG || {};
  var t = null;
  try { t = localStorage.getItem('syntra-theme'); } catch (e) {}
  if (t !== 'dark' && t !== 'light') {
    // sem escolha do visitante: usa o padrão do admin (claro, escuro ou o do aparelho)
    t = null;
    if (C.theme === 'dark') t = 'dark';
    else if (C.theme === 'auto' && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) t = 'dark';
  }
  if (t) d.setAttribute('data-theme', t);

  // abertura com o logo: uma vez por sessão, só no topo da página e sem "reduzir movimento"
  var F = C.features || {};
  var seen = false;
  try { seen = sessionStorage.getItem('syntra-intro') === '1'; } catch (e) {}
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (F.intro !== false && !seen && !reduce && !location.hash && document.getElementById) d.classList.add('is-intro');

  // rede de segurança: se o main.js não carregar, o conteúdo aparece mesmo assim
  setTimeout(function () { if (!window.__syntraReady) { d.classList.remove('js'); d.classList.remove('is-intro'); } }, 3500);
})();
