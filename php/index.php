<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/includes/icons.php';

$pageTitle = 'Syntra — Sistema de gestão para clínicas e hospitais';
$pageDesc  = 'Sistema de gestão para clínicas e hospitais: agenda, recepção, laudos com ditado, faturamento TISS em 5 etapas, repasse médico, comunicação da equipe e BI. Fale com um especialista pelo WhatsApp.';

// Perguntas frequentes (usadas na página e nos dados estruturados para buscadores)
$faqs = [
    ['Preciso instalar alguma coisa?', 'Não. A Syntra roda no navegador e pode ser instalada como aplicativo no computador ou no celular, sem loja de apps. Para PACS e importação de XML, há um agente leve que nossa equipe configura com você.'],
    ['Quanto tempo leva a implantação?', 'Depende do tamanho da operação. O assistente "Pronto para atender" mostra cada etapa e o que falta. Clínicas que já têm cadastros em planilha importam pacientes, procedimentos e profissionais em minutos, com prévia e opção de desfazer.'],
    ['Funciona com convênios?', 'Sim. O faturamento usa os padrões TISS e TUSS, lê XML de convênio e mantém os dados da clínica (CNES, registro ANS) num só lugar.'],
    ['Consigo migrar do meu sistema atual?', 'Sim. Exportando os dados em planilha (CSV), a importação valida linha a linha antes de gravar. Para bases maiores, nossa equipe ajuda na migração.'],
    ['Como ficam a segurança e a LGPD?', 'Cada usuário tem um perfil de acesso, as ações sensíveis ficam na auditoria e a saúde do sistema é monitorada (backups, importação, arquivos). Anexos com código embutido são bloqueados no envio. O recurso de texto automático pode rodar num modelo dentro da rede da clínica.'],
    ['Atende redes com várias unidades?', 'Sim. As unidades ficam na mesma base, com perfis de acesso por unidade, painel consolidado para a diretoria e recebimento de exames e fotos de outros endereços.'],
    ['Tem prescrição digital?', 'Sim. A prescrição da Memed abre numa janela ou num painel ao lado da consulta, sem o médico sair do atendimento.'],
    ['Como funciona o suporte?', 'O suporte pode ver a tela exatamente como o seu usuário vê, em modo só leitura, sem gravar nada. Assim o problema é entendido na hora, sem pedir prints nem acesso remoto.'],
    ['Quanto custa?', 'O investimento depende dos módulos, do número de unidades e de profissionais. A proposta é montada depois do diagnóstico da operação, sem compromisso.'],
];

$modules = [
    'atendimento' => [
        'label' => 'Atendimento', 'icon' => 'stetho',
        'items' => [
            ['users',    'Pacientes',          'Cadastro com busca por nome, CPF ou CNS, convênio e histórico de exames.', 'CPF · CNS'],
            ['calendar', 'Agenda',             'Consultas e exames separados por selo e cor. Ao marcar, procedimento e médico se filtram um ao outro.', 'consultas · exames'],
            ['desk',     'Recepção',           'Chegada, senha e fila do dia. Trocar paciente ou médico da senha exige permissão e fica na auditoria.', 'fila em tempo real'],
            ['stetho',   'Consultório',        'Atendimento e conduta com o painel do médico. A prescrição Memed abre ao lado da consulta.', 'Memed integrada'],
            ['scalpel',  'Centro cirúrgico',   'Agenda por sala e por cirurgião, tempos do procedimento, saída para a RPA e materiais usados.', 'sala · cirurgião · RPA'],
            ['bed',      'Internação',         'Leitos, evolução e alta, ligados ao faturamento.', 'leitos'],
            ['leaf',     'Saúde integrativa',  'Fluxos próprios para terapias e acompanhamento contínuo.', 'sessões'],
            ['funnel',   'CRM / Funil',        'Do primeiro contato ao comparecimento: novo, em contato, agendado, compareceu, ganho.', 'funil de 5 etapas'],
            ['file',     'Laudos',             'Editor com ditado, frases prontas, CID-10 e laudo falado. Fotos do equipamento chegam sem duplicar.', 'ditado · CID-10'],
        ],
    ],
    'financeiro' => [
        'label' => 'Financeiro', 'icon' => 'wallet',
        'items' => [
            ['receipt', 'Faturamento',          'Cobrar, conferir, enviar, receber e tratar glosas. Uma fatura junta vários lotes, de mais de uma unidade.', 'TISS · TUSS · glosas'],
            ['users',   'Repasse médico',       'Produção de cada profissional com dia de corte no mês e o médico cadastrado como fornecedor.', 'dia de corte'],
            ['wallet',  'Financeiro',           'Contas a pagar e a receber, caixa e conciliação do que foi realmente pago.', 'a receber'],
            ['pill',    'Farmácia e estoque',   'Pedido à farmácia em 4 passos, estoque da sala de exames e consumo por procedimento.', 'custo por paciente'],
            ['cart',    'Compras',              'Compras por área. A mercadoria chega pela nota fiscal da SEFAZ e já entra no contas a pagar.', 'NF-e · SEFAZ'],
        ],
    ],
    'gestao' => [
        'label' => 'Gestão', 'icon' => 'chart',
        'items' => [
            ['chart',  'BI & Painéis',          '12 meses de atendimentos, faltas, receita, despesa e exames, com painel para TV.', 'painel de gestão (TV)'],
            ['chat',   'Comunicação da equipe', 'Chat a dois ou em grupo, aviso de não lidas e tarefas com prazo e prioridade. WhatsApp com abertos, pendentes e fechados.', 'chat · tarefas'],
            ['clock',  'Produtividade',         'Tempo de cada tarefa por pessoa e diário de uso, com relatórios no BI para ver onde a operação perde tempo.', 'tempo por tarefa'],
            ['users',  'Origem dos pacientes',  'Mapa por estado, novos x retornos, carteira ativa e quem está sem voltar.', 'reativação'],
            ['shield', 'Qualidade & Segurança', 'Pendências clínicas por médico: malignidade sem conduta, biópsia atrasada, resultado não avisado.', 'nada se perde'],
            ['cog',    'Saúde do sistema',      'Verificação automática de importação, PACS, arquivos e backups, com alerta quando algo para.', 'monitoramento'],
            ['book',   'Manual do sistema',     'Ajuda dentro do próprio sistema, por tela, para a equipe aprender sozinha.', 'ajuda contextual'],
            ['phone',  'App instalável',        'Instale no computador ou no celular direto do navegador, sem loja de aplicativos.', 'PWA'],
        ],
    ],
];

// Dados FICTÍCIOS para a demonstração de laudos.
$laudos = [
    ['sem',  'Ana Ribeiro',        'Endoscopia digestiva alta',      'Dra. Lúcia Prado'],
    ['rasc', 'Bruno Tavares',      'Colonoscopia',                   'Dr. Marcos Lima'],
    ['pend', 'Carla Nogueira',     'EDA com biópsia e teste de urease', 'Dra. Lúcia Prado'],
    ['lib',  'Diego Fontes',       'Ultrassom de abdome total',      'Dr. Rafael Couto'],
    ['sem',  'Elisa Moura',        'Ecocardiograma',                 'Dr. Rafael Couto'],
    ['pend', 'Fábio Antunes',      'Colonoscopia com polipectomia',  'Dr. Marcos Lima'],
    ['lib',  'Gabriela Souto',     'Endoscopia digestiva alta',      'Dra. Lúcia Prado'],
    ['rasc', 'Heitor Campos',      'Raio-X de tórax',                'Dr. Rafael Couto'],
];
$statusLabel = ['sem' => 'Sem laudo', 'rasc' => 'Rascunho', 'pend' => 'Pendente', 'lib' => 'Liberado'];
$counts = array_count_values(array_column($laudos, 0));

$specialties = ['Endoscopia', 'Colonoscopia', 'Radiologia', 'Ultrassonografia', 'Cardiologia', 'Centro cirúrgico', 'Internação', 'Saúde integrativa', 'Consultórios', 'Clínicas multiespecialidade'];

require __DIR__ . '/includes/header.php';
?>

<main id="conteudo">

<!-- =================== HERO =================== -->
<section class="hero" id="topo">
  <canvas class="hero__canvas" data-synapse aria-hidden="true"></canvas>
  <div class="wrap hero__grid">
    <div>
      <span class="eyebrow" data-reveal><span class="presence"><span class="dot <?= $online ? '' : 'dot--off' ?>"></span></span>
        <span data-cfg="hero.eyebrow">Plataforma de gestão para clínicas e hospitais</span></span>
      <h1 class="h1 split-text" data-split data-cfg-title>A sinapse da sua <em>clínica.</em></h1>
      <p class="lead" data-reveal style="--i:3" data-cfg="hero.lead">Agenda, laudos, faturamento de convênio e indicadores de gestão numa só plataforma — para clínicas e hospitais que não podem parar, perder receita nem atrasar um laudo.</p>
      <div class="cta-row" data-reveal style="--i:4">
        <a class="btn btn--primary magnetic" href="<?= cta('hero') ?>" data-cta="hero"><?= icon('calendar') ?> Agendar demonstração executiva <?= icon('arrow', 18, 'i-arrow') ?></a>
        <a class="btn btn--on-dark" href="#resultados">Conhecer a plataforma</a>
      </div>
      <p class="cta-note" data-reveal style="--i:5"><?= icon('clock', 16) ?>
        <?= $online ? 'Atendente online agora — resposta em minutos, sem compromisso.' : 'Fora do horário? Deixe sua mensagem — respondemos no próximo horário comercial.' ?></p>
      <div class="hero__chips" data-reveal style="--i:6" data-cfg-chips>
        <span class="chip"><?= icon('check', 14) ?> Implantação acompanhada</span>
        <span class="chip"><?= icon('check', 14) ?> Faturamento TISS integrado</span>
        <span class="chip"><?= icon('check', 14) ?> Dados de saúde protegidos</span>
      </div>
    </div>

    <!-- Prévia real do produto (tela "Início" do novo visual) -->
    <div class="tilt" data-reveal style="--i:2">
      <div class="app" data-tilt aria-label="Prévia da tela inicial do Syntra" role="img">
        <div class="app__glare"></div>
        <aside class="app__side" aria-hidden="true">
          <div class="app__brand"><?= logo_mark('') ?> Syntra</div>
          <span class="app__sel" data-sel></span>
          <div class="app__grp">Atendimento</div>
          <div class="app__item is-on" data-sel-item><?= icon('desk') ?> Início</div>
          <div class="app__item" data-sel-item><?= icon('users') ?> Pacientes</div>
          <div class="app__item" data-sel-item><?= icon('calendar') ?> Agenda</div>
          <div class="app__item" data-sel-item><?= icon('file') ?> Laudos</div>
          <div class="app__item" data-sel-item><?= icon('funnel') ?> CRM / Funil</div>
          <div class="app__grp">Gestão</div>
          <div class="app__item" data-sel-item><?= icon('receipt') ?> Faturamento</div>
          <div class="app__item" data-sel-item><?= icon('chart') ?> BI & Painéis</div>
        </aside>
        <div class="app__main" aria-hidden="true">
          <div class="app__top">
            <div class="app__search"><?= icon('search') ?> Buscar paciente, laudo…</div>
            <span class="app__pill">Escuro</span>
            <span class="app__avatar">A</span>
          </div>
          <div class="app__h">Bom dia, Dra. Lúcia</div>
          <div class="app__sub">Agenda de hoje · dados ilustrativos</div>
          <div class="kpis">
            <div class="kpi"><small>Agendados</small><b class="tnum" data-count="24">0</b></div>
            <div class="kpi"><small>A confirmar</small><b class="tnum" data-count="5">0</b></div>
            <div class="kpi kpi--ok"><small>Realizados</small><b class="tnum" data-count="11">0</b></div>
            <div class="kpi"><small>Laudos p/ liberar</small><b class="tnum" data-count="3">0</b></div>
          </div>
          <div class="card-ui">
            <div class="ready"><span>Pronto para atender</span><span class="ready__pct tnum" data-ready-pct>0%</span><span class="ready__bar"><i data-ready-bar></i></span><span class="ready__link">Abrir o assistente →</span></div>
            <ul class="steps" data-steps>
              <li><span class="st"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M20 6 9 17l-5-5"/></svg></span><span>Dados da clínica (CNPJ e CNES)</span></li>
              <li><span class="st"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M20 6 9 17l-5-5"/></svg></span><span>Kit da especialidade (procedimentos e modelos de laudo)</span></li>
              <li><span class="st"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M20 6 9 17l-5-5"/></svg></span><span>Médicos com horário na agenda</span></li>
            </ul>
          </div>
          <div class="quick">
            <div><?= icon('calendar') ?> Agendar</div>
            <div><?= icon('users') ?> Novo paciente</div>
            <div><?= icon('file') ?> Laudos</div>
            <div><?= icon('chart') ?> BI</div>
          </div>
        </div>
      </div>
      <div class="float-note float-note--a" aria-hidden="true">
        <span class="float-note__ic" style="background:#dcfce7;color:#15803d"><?= icon('check', 18) ?></span>
        <div><b>Laudo liberado</b><span>EDA · Gabriela S. · agora</span></div>
      </div>
      <div class="float-note float-note--b" aria-hidden="true">
        <span class="float-note__ic" style="background:#fef3c7;color:#b45309"><?= icon('alert', 18) ?></span>
        <div><b>Alergia não perguntada</b><span>Antes da sedação</span></div>
      </div>
    </div>
  </div>
  <div class="hero__fade"></div>
</section>

<!-- =================== RESULTADOS PARA A GESTÃO =================== -->
<section class="section results" id="resultados">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Para quem decide</span>
      <h2 class="h2 split-text" data-split>O que muda na gestão da sua operação.</h2>
      <p class="lead" data-reveal>Menos retrabalho na ponta, mais controle na direção. A Syntra conecta o atendimento ao faturamento e aos indicadores, para a gestão enxergar a operação inteira em tempo real.</p>
    </div>
    <div class="results__grid">
      <?php foreach ([
          ['receipt', 'Receita protegida',      'A guia TISS nasce do que foi feito no atendimento e é acompanhada até o dinheiro entrar. Glosa tratada, não descoberta no mês seguinte.'],
          ['file',    'Laudos no prazo',        'Pendências por médico, alerta de atraso e travas de segurança clínica. Nada fica esquecido entre o exame e a liberação.'],
          ['chart',   'Decisão com dados',      'Produção por médico, faltas, receita e despesa em 12 meses, num painel que pode ir para a TV da diretoria.'],
          ['building','Operação que escala',    'Várias unidades na mesma base, faturamento e repasse médico centralizados, perfis de acesso e auditoria.'],
      ] as $i => [$ic, $t, $d]): ?>
        <article class="result" data-reveal style="--i:<?= $i ?>">
          <span class="result__ic"><?= icon($ic, 22) ?></span>
          <h3><?= $t ?></h3>
          <p><?= $d ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="billing" data-reveal>
      <div class="billing__head">
        <b>Faturamento ponta a ponta</b>
        <span>Do atendimento ao dinheiro na conta, em cinco etapas acompanhadas.</span>
      </div>
      <ol class="billing__steps">
        <?php foreach ([
            ['Cobrar',   'fila "a faturar" com filtros'],
            ['Conferir', 'guias revisadas antes de sair'],
            ['Enviar',   'lotes e faturas por convênio'],
            ['Receber',  'baixa do que foi pago'],
            ['Glosas',   'recurso do que voltou'],
        ] as $i => [$t, $d]): ?>
          <li style="--i:<?= $i ?>"><span class="billing__n tnum"><?= $i + 1 ?></span><b><?= $t ?></b><small><?= $d ?></small></li>
        <?php endforeach; ?>
      </ol>
    </div>
    <p class="results__spec" data-reveal>Kits prontos por especialidade: <?= e(implode(' · ', $specialties)) ?>.</p>
  </div>
</section>

<!-- =================== PROBLEMA x SOLUÇÃO =================== -->
<section class="section" id="porque">
  <div class="wrap split">
    <div>
      <span class="eyebrow" data-reveal>Por que Syntra</span>
      <h2 class="h2 split-text" data-split>Sua clínica não precisa de seis sistemas.</h2>
      <p class="lead" data-reveal>Quando agenda, laudo e faturamento não se falam, alguém redigita o paciente, a guia volta glosada e o laudo fica esquecido. A Syntra liga essas pontas: o que a recepção registra chega à sala, ao laudo e ao convênio.</p>
      <div class="seg" role="tablist" aria-label="Comparar" data-seg>
        <span class="seg__thumb" aria-hidden="true"></span>
        <button role="tab" aria-selected="true" aria-controls="cmp-hoje" id="tab-hoje">Como é hoje</button>
        <button role="tab" aria-selected="false" aria-controls="cmp-syntra" id="tab-syntra" tabindex="-1">Com a Syntra</button>
      </div>
    </div>
    <div class="compare" data-reveal>
      <div class="compare__pane" id="cmp-hoje" role="tabpanel" aria-labelledby="tab-hoje">
        <div class="chaos"><?= icon('x', 18) ?> Agenda numa planilha, confirmação no celular pessoal</div>
        <div class="chaos"><?= icon('x', 18) ?> Paciente cadastrado três vezes, com dados diferentes</div>
        <div class="chaos"><?= icon('x', 18) ?> Laudo digitado no Word e copiado para o e-mail</div>
        <div class="chaos"><?= icon('x', 18) ?> Guia do convênio montada à mão, glosa descoberta no mês seguinte</div>
        <div class="chaos"><?= icon('x', 18) ?> Ninguém sabe quantos laudos estão atrasados</div>
        <div class="chaos"><?= icon('x', 18) ?> Relatório de gestão só no fim do mês — se sair</div>
      </div>
      <div class="compare__pane" id="cmp-syntra" role="tabpanel" aria-labelledby="tab-syntra" hidden>
        <div class="unified">
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> Agenda com confirmação e fila da recepção <small>Agenda</small></div>
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> Um cadastro por paciente (CPF/CNS) <small>Pacientes</small></div>
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> Laudo com ditado, frases prontas e CID-10 <small>Laudos</small></div>
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> Faturamento em 5 etapas, do lote à glosa <small>Faturamento</small></div>
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> Pendências por médico, com alerta <small>Qualidade</small></div>
          <div class="unified__row"><?= icon('check', 18, 'ok') ?> BI de 12 meses em tempo real e painel para TV <small>BI</small></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- =================== MÓDULOS =================== -->
<section class="section" id="modulos" style="background:var(--surface-2);border-block:1px solid var(--line)">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Módulos</span>
      <h2 class="h2 split-text" data-split>Tudo o que a clínica faz, num lugar só.</h2>
      <p class="lead" data-reveal>Comece com o que você precisa hoje e ligue o resto quando fizer sentido. Os módulos compartilham o mesmo paciente, a mesma agenda e o mesmo caixa.</p>
    </div>

    <div class="tabs" role="tablist" aria-label="Áreas do sistema" data-tabs data-reveal>
      <span class="tabs__thumb" aria-hidden="true"></span>
      <?php $first = true; foreach ($modules as $key => $grp): ?>
        <button role="tab" id="t-<?= $key ?>" aria-controls="p-<?= $key ?>" aria-selected="<?= $first ? 'true' : 'false' ?>" <?= $first ? '' : 'tabindex="-1"' ?>>
          <?= icon($grp['icon'], 17) ?> <?= e($grp['label']) ?> <span class="tnum" style="opacity:.6;font-weight:500"><?= count($grp['items']) ?></span>
        </button>
      <?php $first = false; endforeach; ?>
    </div>

    <?php $first = true; foreach ($modules as $key => $grp): ?>
      <div class="tab-panel" id="p-<?= $key ?>" role="tabpanel" aria-labelledby="t-<?= $key ?>" <?= $first ? '' : 'hidden' ?>>
        <?php foreach ($grp['items'] as $i => [$ic, $name, $desc, $tag]): ?>
          <article class="mod" style="--i:<?= $i ?>" <?= $first ? 'data-reveal' : '' ?>>
            <div class="mod__ic"><?= icon($ic, 22) ?></div>
            <h3><?= e($name) ?></h3>
            <p><?= e($desc) ?></p>
            <span class="mod__tag"><?= e($tag) ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    <?php $first = false; endforeach; ?>

    <div class="mods-cta" data-reveal>
      <p>Cada operação é diferente. Montamos a proposta a partir dos seus fluxos, especialidades e convênios.</p>
      <a class="btn btn--primary magnetic" href="<?= cta('modulos') ?>" data-cta="modulos">Solicitar proposta personalizada <?= icon('arrow', 18, 'i-arrow') ?></a>
    </div>
  </div>
</section>

<!-- =================== LAUDOS (demo interativa) =================== -->
<section class="section" id="laudos">
  <div class="wrap demo">
    <div>
      <span class="eyebrow" data-reveal>Laudos</span>
      <h2 class="h2 split-text" data-split>Nenhum laudo fica para trás.</h2>
      <p class="lead" data-reveal>Cada linha mostra a cor da sua situação. Filtre com um toque e veja o que está sem laudo, em rascunho, pendente ou liberado.</p>
      <ul class="feature-list">
        <li data-reveal style="--i:1"><?= icon('chat', 22) ?><span><b>Ditado e laudo falado na sala.</b> Fale o exame, monte o laudo e passe para o próximo paciente.</span></li>
        <li data-reveal style="--i:2"><?= icon('file', 22) ?><span><b>Laudos padrão por procedimento,</b> frases prontas, CID-10 e anatomopatológico no mesmo editor.</span></li>
        <li data-reveal style="--i:3"><?= icon('alert', 22) ?><span><b>Travas de segurança clínica:</b> "alergia não perguntada", achado crítico para o solicitante e biópsia atrasada.</span></li>
        <li data-reveal style="--i:4"><?= icon('users', 22) ?><span><b>"Só os meus laudos":</b> cada médico abre a própria fila, e as fotos chegam do equipamento com a pasta de origem, sem duplicar.</span></li>
      </ul>
      <div class="cta-row" data-reveal style="--i:5">
        <a class="btn btn--primary magnetic" href="<?= cta('demo') ?>" data-cta="laudos"><?= icon('calendar', 18) ?> Agendar demonstração</a>
      </div>
    </div>

    <div class="reports" data-reveal style="--i:1">
      <div class="reports__head">
        <b><span class="tnum" data-total><?= count($laudos) ?></span> laudos</b>
        <div class="pills" role="group" aria-label="Filtrar por situação" data-pills>
          <span class="pills__thumb" aria-hidden="true"></span>
          <button type="button" aria-pressed="true" data-f="all">Todos</button>
          <?php foreach ($statusLabel as $k => $label): ?>
            <button type="button" aria-pressed="false" data-f="<?= $k ?>"><?= $label ?> <i class="tnum"><?= $counts[$k] ?? 0 ?></i></button>
          <?php endforeach; ?>
        </div>
      </div>
      <ul class="rows" aria-live="polite">
        <?php foreach ($laudos as $n => [$s, $pac, $proc, $doc]): ?>
          <li class="row" data-s="<?= $s ?>">
            <span class="bullet" aria-hidden="true"></span>
            <span><b><?= e($pac) ?></b><small><?= e($proc) ?></small></span>
            <span class="doc"><small><?= e($doc) ?></small></span>
            <span class="badge"><?= $statusLabel[$s] ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="reports__foot">Demonstração com dados fictícios.</div>
    </div>
  </div>
</section>

<!-- =================== JORNADA =================== -->
<section class="section" id="jornada" style="background:var(--surface-2);border-block:1px solid var(--line)">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Fluxo do paciente</span>
      <h2 class="h2 split-text" data-split>Do agendamento ao relatório, sem redigitar nada.</h2>
    </div>
    <div class="journey" data-journey>
      <div class="journey__line" aria-hidden="true"><i></i></div>
      <?php
      $journey = [
          ['calendar', 'Agenda',      'Horário marcado e confirmado; o CRM acompanha quem ainda não veio.'],
          ['desk',     'Recepção',    'Check-in com convênio; o paciente entra na fila da sala.'],
          ['stetho',   'Sala',        'O médico vê o próximo paciente e registra o exame e as fotos.'],
          ['file',     'Laudo',       'Ditado, modelo padrão e liberação com trava de segurança.'],
          ['receipt',  'Faturamento', 'Guia TISS gerada do que foi feito, conferida, enviada e acompanhada até receber.'],
          ['chart',    'BI',          'Receita, faltas e produção por médico atualizadas na hora.'],
      ];
      foreach ($journey as $i => [$ic, $t, $d]): ?>
        <div class="step" data-reveal style="--i:<?= $i ?>">
          <div class="step__n"><?= icon($ic, 24) ?></div>
          <h3><?= $t ?></h3>
          <p><?= $d ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== IMPLANTAÇÃO =================== -->
<section class="section" id="implantacao">
  <div class="wrap onb">
    <div>
      <span class="eyebrow" data-reveal>Implantação</span>
      <h2 class="h2 split-text" data-split>Pronta para atender, etapa por etapa.</h2>
      <p class="lead" data-reveal>Um assistente mostra o que falta para a sua clínica começar e leva direto à tela certa. Traga pacientes, procedimentos e profissionais de uma planilha, com prévia, validação linha a linha e opção de desfazer.</p>
      <div class="stats" data-reveal>
        <div class="stat"><b class="tnum" data-count="<?= array_sum(array_map(fn($g) => count($g['items']), $modules)) ?>">0</b><span>módulos integrados</span></div>
        <div class="stat"><b>1</b><span>cadastro por paciente, em todos os módulos</span></div>
        <div class="stat"><b>TISS</b><span>faturamento de convênio integrado</span></div>
      </div>
      <div class="cta-row" data-reveal>
        <a class="btn btn--primary magnetic" href="<?= cta('implantacao') ?>" data-cta="implantacao">Planejar a implantação <?= icon('arrow', 18, 'i-arrow') ?></a>
      </div>
      <p class="cta-note" data-reveal><?= icon('shield', 16) ?> Vindo de outro sistema? A migração dos dados é feita com a nossa equipe.</p>
    </div>

    <div class="onb__card" data-reveal data-onboarding>
      <div class="ready"><span>Pronto para atender</span><span class="ready__pct tnum" data-ready-pct>0%</span></div>
      <div class="ready__bar" style="margin-top:12px"><i data-ready-bar></i></div>
      <div class="onb__meta"><span><span class="tnum" data-ready-n>0</span> de 6 etapas prontas</span><span>Assistente de implantação</span></div>
      <ul class="steps" data-steps>
        <?php foreach (['Dados da clínica (CNPJ, CNES e registro ANS)', 'Convênios e planos', 'Procedimentos com código TUSS', 'Profissionais, acessos e CRM', 'Kit da especialidade', 'Médicos com horário na agenda'] as $st): ?>
          <li><span class="st"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><path d="M20 6 9 17l-5-5"/></svg></span><span><?= $st ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- =================== INTEGRAÇÕES + SEGURANÇA =================== -->
<section class="section" id="seguranca" style="background:var(--surface-2);border-block:1px solid var(--line)">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Integrações e segurança</span>
      <h2 class="h2 split-text" data-split>Fala a língua da saúde. Protege o que é sensível.</h2>
      <p class="lead" data-reveal>Padrões do setor para convênios e equipamentos, e controles pensados para dados de saúde.</p>
    </div>
    <div class="integr">
      <?php foreach (['TISS', 'TUSS', 'XML de convênio', 'CID-10', 'CNES', 'ANS', 'PACS / DICOM', 'Pixeon', 'Fujinon', 'Memed', 'NF-e / SEFAZ', 'iKap', 'WhatsApp', 'Importação CSV', 'Painel de chamada'] as $i => $t): ?>
        <span class="chip" data-reveal style="--i:<?= $i % 6 ?>"><?= e($t) ?></span>
      <?php endforeach; ?>
    </div>
    <div class="sec-grid">
      <?php foreach ([
          ['lock',   'Acesso por perfil',      'Médico, recepção, enfermagem e gestão veem só o que precisam.'],
          ['shield', 'Auditoria',              'Ações sensíveis, trocas na recepção e uso de IA ficam registrados, com data e responsável.'],
          ['cog',    'Saúde do sistema',       'Importação, PACS e backups conferidos de forma automática; anexos com código são barrados.'],
          ['sparkle','IA dentro da sua rede',  'O texto automático pode rodar num modelo local, sem enviar dados para fora.'],
      ] as $i => [$ic, $t, $d]): ?>
        <div class="sec" data-reveal style="--i:<?= $i ?>"><?= icon($ic, 24) ?><h3><?= $t ?></h3><p><?= $d ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== PARA QUEM =================== -->
<section class="section" id="paraquem">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Para quem</span>
      <h2 class="h2 split-text" data-split>Do consultório ao hospital.</h2>
    </div>
    <div class="who">
      <?php foreach ([
          ['stetho',   'Clínicas e consultórios',   'Agenda, prontuário, financeiro e CRM para crescer sem planilha.', 'clinica'],
          ['file',     'Centros de diagnóstico',    'Endoscopia, imagem e cardiologia com laudo por voz e PACS.', 'diagnostico'],
          ['hospital', 'Hospitais',                 'Internação, centro cirúrgico por sala e cirurgião, farmácia, faturamento e repasse médico.', 'hospital'],
          ['building', 'Redes e unidades remotas',  'Várias unidades num só painel, com fotos e exames chegando de outros endereços.', 'rede'],
      ] as $i => [$ic, $t, $d, $o]): ?>
        <a href="<?= cta('demo') ?>&perfil=<?= $o ?>" data-cta="perfil-<?= $o ?>" data-reveal style="--i:<?= $i ?>">
          <?= icon($ic, 26) ?><h3><?= $t ?></h3><p><?= $d ?></p>
          <span class="more">Conversar sobre a minha operação <?= icon('arrow', 16) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== COMO TRABALHAMOS =================== -->
<section class="section process" id="processo">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow" data-reveal>Como trabalhamos</span>
      <h2 class="h2 split-text" data-split>Da primeira conversa à operação rodando.</h2>
      <p class="lead" data-reveal>Um processo conduzido junto com a sua equipe, para a troca de sistema não parar o atendimento.</p>
    </div>
    <ol class="process__list">
      <?php foreach ([
          ['Diagnóstico da operação', 'Uma conversa com a gestão para entender fluxos, especialidades, convênios e o que precisa melhorar.'],
          ['Demonstração no seu cenário', 'A plataforma apresentada com a rotina da sua clínica ou hospital, não com um roteiro genérico.'],
          ['Implantação acompanhada', 'Migração dos dados, kit da especialidade, configuração dos acessos e treinamento das equipes.'],
          ['Evolução contínua', 'Suporte que vê a tela do usuário sem alterar nada, e novas versões que nascem da rotina dos clientes.'],
      ] as $i => [$t, $d]): ?>
        <li class="process__step" data-reveal style="--i:<?= $i ?>">
          <span class="process__n tnum"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <h3><?= $t ?></h3>
          <p><?= $d ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
    <div class="process__cta" data-reveal>
      <a class="btn btn--primary magnetic" href="<?= cta('proposta') ?>" data-cta="proposta">Começar pelo diagnóstico <?= icon('arrow', 18, 'i-arrow') ?></a>
      <p class="cta-note"><?= icon('clock', 16) ?> Sem compromisso. A conversa começa pelo WhatsApp e segue no canal que você preferir.</p>
    </div>
  </div>
</section>

<!-- =================== FAQ =================== -->
<section class="section" id="faq">
  <div class="wrap faq">
    <div class="faq__aside">
      <span class="eyebrow" data-reveal>Dúvidas</span>
      <h2 class="h2 split-text" data-split>Perguntas frequentes.</h2>
      <p class="lead" data-reveal>Não encontrou o que procura? Um consultor responde pelo WhatsApp.</p>
      <div class="cta-row" data-reveal><a class="btn btn--ghost" href="<?= cta('faq') ?>" data-cta="faq"><?= icon('whatsapp', 18) ?> Falar com um consultor</a></div>
    </div>
    <div class="acc" data-acc>
      <?php foreach ($faqs as $i => [$q, $a]): ?>
        <div class="acc__item" data-reveal style="--i:<?= $i ?>">
          <button class="acc__btn" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $i ?>" id="faq-b<?= $i ?>"><?= e($q) ?> <?= icon('plus', 22) ?></button>
          <div class="acc__body" id="faq-<?= $i ?>" role="region" aria-labelledby="faq-b<?= $i ?>"><div><p><?= e($a) ?></p></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- =================== CTA FINAL + FORM =================== -->
<section id="contato" style="padding-bottom:0">
  <div class="wrap">
    <div class="final" data-reveal>
      <canvas data-synapse data-density="0.6" aria-hidden="true"></canvas>
      <div>
        <span class="eyebrow">Demonstração executiva</span>
        <h2 class="h2" style="margin-top:14px">Veja a Syntra aplicada à realidade da sua operação.</h2>
        <p class="lead">Conte em poucos segundos como é a sua operação. Um consultor recebe as informações e prepara uma apresentação feita para o seu cenário.</p>
        <p class="cta-note" style="color:rgb(226 238 252 / .8)"><span class="dot <?= $online ? '' : 'dot--off' ?>"></span>
          <span data-hours-short><?= $online ? 'Atendentes online agora' : 'Atendimento humano seg. a sex., ' . BUSINESS_START . '–' . BUSINESS_END ?></span></p>
      </div>

      <form class="form" method="post" action="atendimento.php?origem=form" data-form novalidate>
        <h3>Agendar demonstração</h3>
        <p>Só o nome é obrigatório.</p>
        <div class="field">
          <label for="f-nome">Seu nome</label>
          <input id="f-nome" name="nome" autocomplete="name" required maxlength="60" placeholder="Ex.: Ana Souza" aria-describedby="f-nome-erro">
          <span class="field-error" id="f-nome-erro" role="alert" hidden>Diga seu nome para o atendente saber com quem fala.</span>
        </div>
        <div class="field">
          <label for="f-clinica">Clínica ou hospital</label>
          <input id="f-clinica" name="clinica" autocomplete="organization" maxlength="80" placeholder="Ex.: Clínica Bem Viver">
        </div>
        <div class="field">
          <label for="f-cargo">Seu cargo</label>
          <select id="f-cargo" name="cargo">
            <option value="">Selecione</option>
            <option>Sócio ou diretor</option><option>Gestor ou administrador</option><option>Médico responsável</option><option>TI</option><option>Outro</option>
          </select>
        </div>
        <fieldset class="field">
          <legend>Tipo de operação</legend>
          <div class="opts">
            <?php foreach (['Clínica', 'Centro de diagnóstico', 'Hospital', 'Consultório'] as $o): ?>
              <label><input type="radio" name="perfil" value="<?= $o ?>"><span><?= $o ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <div class="field-2">
          <div class="field">
            <label for="f-equipe">Profissionais de saúde</label>
            <select id="f-equipe" name="equipe">
              <option value="">Selecione</option>
              <option>1 a 3</option><option>4 a 10</option><option>11 a 30</option><option>Mais de 30</option>
            </select>
          </div>
          <div class="field">
            <label for="f-assunto">Quero falar sobre</label>
            <select id="f-assunto" name="assunto">
              <option>Demonstração</option><option>Proposta comercial</option><option>Implantação</option><option>Migração de dados</option><option>Faturamento / convênios</option>
            </select>
          </div>
        </div>
        <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn btn--primary magnetic" type="submit"><?= icon('calendar') ?> Solicitar demonstração <?= icon('arrow', 18, 'i-arrow') ?></button>
        <p class="form__msg" data-form-msg role="status" hidden>Abrimos o WhatsApp em outra aba com a sua mensagem. <a data-form-link href="#" target="_blank" rel="noopener" hidden>Não abriu? Abrir conversa</a></p>
        <small>A conversa abre no WhatsApp com a mensagem pronta. Nada é enviado sem você confirmar.</small>
      </form>
    </div>
  </div>
</section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
