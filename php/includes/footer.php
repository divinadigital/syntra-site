<footer class="footer">
  <div class="wrap">
    <div class="footer__grid">
      <div class="footer__brand">
        <span class="logo"><?= logo_full() ?></span>
        <p>Gestão para clínicas e hospitais — agenda, atendimento, laudos, faturamento e BI no mesmo lugar.</p>
        <a class="btn btn--wa btn--sm" href="<?= cta('default') ?>" data-cta="footer"><?= icon('whatsapp', 18) ?> Chamar no WhatsApp</a>
      </div>
      <div>
        <h2 class="footer__h">Produto</h2>
        <ul>
          <li><a href="#resultados">Resultados</a></li>
          <li><a href="#modulos">Módulos</a></li>
          <li><a href="#processo">Como trabalhamos</a></li>
          <li><a href="#laudos">Laudos</a></li>
          <li><a href="#seguranca">Segurança</a></li>
        </ul>
      </div>
      <div>
        <h2 class="footer__h">Atendimento</h2>
        <ul>
          <li><a href="<?= cta('demo') ?>">Agendar demonstração executiva</a></li>
          <li><a href="<?= cta('implantacao') ?>">Implantação e migração</a></li>
          <li><a href="mailto:<?= CONTACT_EMAIL ?>" data-cfg-email><?= CONTACT_EMAIL ?></a></li>
        </ul>
      </div>
      <div>
        <h2 class="footer__h">Clientes</h2>
        <ul>
          <li><a href="<?= APP_URL ?>/login" rel="noopener">Entrar no sistema</a></li>
          <li><a href="<?= APP_URL ?>/login/esqueci" rel="noopener">Esqueci minha senha</a></li>
        </ul>
      </div>
    </div>
    <div class="footer__bottom">
      <span>© <?= date('Y') ?> Syntra · <?= SITE_TAGLINE ?></span>
      <span data-hours-label>Atendimento humano: seg. a sex., <?= BUSINESS_START ?>–<?= BUSINESS_END ?></span>
    </div>
  </div>
</footer>

<div class="fab" id="fab">
  <div class="fab__bubble" role="status">
    <b><span class="dot <?= $online ? '' : 'dot--off' ?>"></span><?= $online ? 'Atendente online' : 'Deixe sua mensagem' ?></b>
    <?= $online ? 'Tire sua dúvida agora pelo WhatsApp.' : 'Respondemos no próximo horário comercial.' ?>
  </div>
  <a class="fab__btn" href="<?= cta('flutuante') ?>" data-cta="flutuante" aria-label="Falar com um atendente no WhatsApp"><?= icon('whatsapp', 28) ?></a>
</div>

<script src="assets/js/main.js?v=10" defer></script>
</body>
</html>
