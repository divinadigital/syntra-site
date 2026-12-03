<?php
/**
 * Gera a versão estática do site (GitHub Pages) a partir do index.php.
 *
 *   php tools/build-pages.php ["caminho/do/repositorio"]
 *
 * Sobrescreve: index.html, 404.html, sitemap.xml, robots.txt, manifest e assets (css, js, imagens).
 * Não toca em: config.js, admin.html, assets/js/apply-config.js, assets/js/admin.js, assets/css/admin.css.
 */
$site = dirname(__DIR__);
$dest = $argv[1] ?? (dirname(__DIR__, 2) . '/syntra-github');
foreach (['/assets/css', '/assets/js', '/assets/img'] as $d) {
    if (!is_dir($dest . $d)) mkdir($dest . $d, 0777, true);
}

$_SERVER['REQUEST_METHOD'] = 'GET';
ob_start();
include $site . '/index.php';
$html = ob_get_clean();

// CTAs: link direto para o WhatsApp (funciona sem JS) + data-origem para o config.js reescrever
$perfis = ['clinica' => 'clínica / consultório', 'diagnostico' => 'centro de diagnóstico', 'hospital' => 'hospital', 'rede' => 'rede com várias unidades'];
$html = preg_replace_callback('/href="atendimento\.php\?origem=([a-z_]+)(?:&(?:amp;)?perfil=([a-z]+))?"/', function ($m) use ($perfis) {
    $msg = CTA_MESSAGES[$m[1]] ?? CTA_MESSAGES['default'];
    if (!empty($m[2]) && isset($perfis[$m[2]])) $msg .= ' Perfil: ' . $perfis[$m[2]] . '.';
    return 'href="https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($msg) . '" rel="noopener" data-origem="' . $m[1] . '"'
        . (!empty($m[2]) ? ' data-perfil="' . $m[2] . '"' : '');
}, $html);
$html = preg_replace('/\s*method="post" action="atendimento\.php\?origem=form"/', '', $html);

// Status de horário: calculado no navegador pelo apply-config.js
$html = str_replace(' dot--off', '', $html);
$html = str_replace(
    ['Fora do horário? Deixe sua mensagem — respondemos no próximo horário comercial.', 'Atendente online agora — resposta em minutos, sem compromisso.'],
    '<span data-hours-note>Atendimento humano seg. a sex., ' . BUSINESS_START . '–' . BUSINESS_END . '.</span>', $html);

// config.js (editado pelo admin) carrega antes do boot.js; apply-config.js roda antes do main.js
$n = 0;
$html = preg_replace('/(<script src="assets\/js\/boot\.js[^"]*"><\/script>)/', '<script src="config.js"></script>' . "\n  " . '$1', $html, 1, $n);
if ($n !== 1) { fwrite(STDERR, "ERRO: boot.js não encontrado no HTML\n"); exit(1); }
$html = preg_replace('/(<script src="assets\/js\/main\.js[^"]*" defer><\/script>)/', '<script src="assets/js/apply-config.js?v=4" defer></script>' . "\n" . '$1', $html, 1, $n);
if ($n !== 1) { fwrite(STDERR, "ERRO: main.js não encontrado no HTML\n"); exit(1); }
if (preg_match('/<script(?![^>]*\bsrc=)(?![^>]*application\/ld\+json)[^>]*>/', $html)) { fwrite(STDERR, "ERRO: há script inline; a política de segurança (CSP) vai bloquear\n"); exit(1); }

file_put_contents($dest . '/index.html', $html);
foreach (['assets/css/style.css', 'assets/js/main.js', 'assets/js/boot.js', 'manifest.webmanifest'] as $f) {
    copy("$site/$f", "$dest/$f");
}
foreach (glob($site . '/assets/img/*') as $f) {
    copy($f, $dest . '/assets/img/' . basename($f));
}
file_put_contents($dest . '/.nojekyll', '');

// ---------- SEO ----------
$base = rtrim(SITE_URL, '/');
$path = rtrim((string) parse_url($base, PHP_URL_PATH), '/') . '/';
file_put_contents($dest . '/sitemap.xml',
    '<?xml version="1.0" encoding="UTF-8"?>' . "\n" .
    '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" .
    "  <url><loc>$base/</loc><lastmod>" . date('Y-m-d') . "</lastmod><changefreq>monthly</changefreq><priority>1.0</priority></url>\n" .
    "</urlset>\n");
// Obs.: buscadores só leem robots.txt na raiz do domínio; passa a valer por completo com domínio próprio.
file_put_contents($dest . '/robots.txt', "User-agent: *\nAllow: /\n\nSitemap: $base/sitemap.xml\n");

// ---------- Página 404 (caminhos absolutos: o GitHub Pages a serve em qualquer nível) ----------
$p404 = <<<HTML
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Security-Policy" content="default-src 'none'; style-src 'unsafe-inline'; img-src 'self'; base-uri 'none'; form-action 'none'">
<meta name="robots" content="noindex">
<title>Página não encontrada · Syntra</title>
<link rel="icon" href="{$path}assets/img/favicon.svg" type="image/svg+xml">
<style>
  html, body { height: 100%; margin: 0; }
  body { display: grid; place-items: center; font: 16px/1.6 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #fff; text-align: center; padding: 24px; box-sizing: border-box;
    background: radial-gradient(900px 500px at 90% 110%, rgba(46,140,235,.55), transparent 60%), linear-gradient(135deg, #0b2f57, #0f4f93 55%, #1268bf); }
  img { width: 64px; height: 64px; }
  h1 { font-size: clamp(30px, 6vw, 46px); letter-spacing: -.03em; line-height: 1.1; margin: 20px 0 10px; }
  p { margin: 0 auto 28px; max-width: 44ch; color: rgba(226,238,252,.85); }
  .row { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
  a { display: inline-flex; align-items: center; height: 50px; padding: 0 22px; border-radius: 12px; font-weight: 650; text-decoration: none; color: #fff; border: 1px solid rgba(255,255,255,.28); background: rgba(255,255,255,.08); }
  a.p { background: linear-gradient(180deg, #1a7ad6, #0e5aa6); border-color: transparent; }
  a:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
</style>
</head>
<body>
<main>
  <img src="{$path}assets/img/favicon.svg" alt="Syntra">
  <h1>Essa página não existe.</h1>
  <p>O endereço pode ter mudado ou sido digitado errado. O site da Syntra continua no mesmo lugar.</p>
  <div class="row">
    <a class="p" href="{$path}">Ir para o início</a>
    <a href="{$path}#contato">Falar com um atendente</a>
  </div>
</main>
</body>
</html>

HTML;
file_put_contents($dest . '/404.html', $p404);

echo "ok -> $dest\n";
echo "canonical: $base/\n";
echo "CTAs com data-origem: " . substr_count($html, 'data-origem=') . " | atendimento.php restantes: " . substr_count($html, 'atendimento.php') . "\n";
