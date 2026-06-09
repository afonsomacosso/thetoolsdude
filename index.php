<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

$db = getDB();

/* Fallback data if DB not yet set up */
$defaultStats = [
  ['number' => '18', 'suffix' => '', 'label' => 'Anos de Experiência'],
  ['number' => '72', 'suffix' => '%', 'label' => 'Técnicos Nacionais'],
  ['number' => '4',  'suffix' => '', 'label' => 'Países de Operação'],
  ['number' => '7',  'suffix' => '', 'label' => 'Linhas de Serviço'],
];

$defaultServices = [
  [
    'title' => 'Ensaios Não Destrutivos',
    'desc'  => 'Inspecção de materiais sem danos, reduzindo custos e garantindo qualidade. Amplamente utilizado nas indústrias petroquímica e aeronáutica.',
    'icon'  => 'ndt',
  ],
  [
    'title' => 'Inspecção de Tubulares',
    'desc'  => 'Avaliação das condições internas e externas de tubos, conectores roscados e equipamentos de manuseamento de campo petrolífero.',
    'icon'  => 'pipe',
  ],
  [
    'title' => 'Inspecção de Revestimento e Pintura',
    'desc'  => 'Fornecimento de inspectores de pintura qualificados. Os nossos peritos são reconhecidos pela FROSIO, NACE, ICorr, BGAS e SSPC.',
    'icon'  => 'coating',
  ],
  [
    'title' => 'Inspecção de Equipamentos de Elevação',
    'desc'  => 'Equipa de inspectores experientes e altamente qualificados certificados internacionalmente para gruas, empilhadores, plataformas e guinchos.',
    'icon'  => 'lifting',
  ],
  [
    'title' => 'Inspecção Electro-Magnética',
    'desc'  => 'Utilização de equipamento de detecção de fluxo magnético para examinar a superfície externa e interna do tubo.',
    'icon'  => 'emi',
  ],
  [
    'title' => 'Inspecção QA/QC e Serviços de Energia',
    'desc'  => 'Controlo de qualidade completo e serviços energéticos que garantem conformidade com as normas internacionais aplicáveis.',
    'icon'  => 'qa',
  ],
];

$csrf = generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="ENAGOL — Energias de Angola, Lda. Empresa angolana especializada em engenharia e serviços técnicos para a indústria petrolífera, gasífera e energética.">
  <meta name="keywords" content="ENAGOL, Angola, oil gas, inspecção, NDT, tubulares, lifting, energia, Luanda">
  <meta property="og:title"       content="ENAGOL — Energias de Angola, Lda">
  <meta property="og:description" content="Soluções inovadoras e sustentáveis para a indústria de petróleo, gás e energia.">
  <meta property="og:type"        content="website">
  <title>ENAGOL — Energias de Angola, Lda</title>

  <link rel="icon" type="image/png" href="assets/images/favicon.png">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>

<!-- ══════════════════════════════════════════
     HEADER
══════════════════════════════════════════ -->
<header id="header">
  <div class="inner">
    <a href="#" class="logo">
      <img src="assets/images/logo-white.png"
           onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
           alt="ENAGOL">
      <span class="logo-text" style="display:none;">enagol</span>
    </a>

    <nav>
      <a href="#about">Sobre Nós</a>
      <a href="#services">Serviços</a>
      <a href="#angolanization">Angolanização</a>
      <a href="#clients">Clientes</a>
      <a href="#contact" class="nav-cta">Fale Connosco</a>
    </nav>

    <button class="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- Mobile overlay menu -->
<div class="mobile-menu">
  <a href="#about">Sobre Nós</a>
  <a href="#services">Serviços</a>
  <a href="#angolanization">Angolanização</a>
  <a href="#clients">Clientes</a>
  <a href="#contact" class="nav-cta" style="margin-top:8px;">Fale Connosco</a>
</div>


<!-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ -->
<section id="hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="hero-particles"></div>

  <div class="hero-content">
    <div class="hero-badge">
      <span class="hero-badge-dot"></span>
      Fundada em 2008 &nbsp;·&nbsp; Angola, Namíbia, Maurícias, Moçambique
    </div>

    <h1 class="hero-title">
      <span class="thin">Líderes em</span><br>
      Engenharia e <span class="accent">Inspecção</span><br>
      <span class="thin">no Sector Energético</span>
    </h1>

    <p class="hero-desc">
      Empresa angolana privada especializada em soluções inovadoras,
      funcionais e fiáveis para os sectores de petróleo, gás e energia —
      com mais de 18 anos de experiência comprovada no terreno.
    </p>

    <div class="hero-actions">
      <a href="#services" class="btn btn-primary">
        <?php echo svgIcon('arrow-right'); ?>
        Os Nossos Serviços
      </a>
      <a href="#contact" class="btn btn-outline">
        <?php echo svgIcon('mail'); ?>
        Contacte-Nos
      </a>
    </div>
  </div>

  <div class="hero-scroll">
    <?php echo svgIcon('chevron-down'); ?>
    <span>Explorar</span>
  </div>
</section>


<!-- ══════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════ -->
<div id="stats-bar">
  <div class="stats-bar-inner">
    <div class="stat-item">
      <span class="stat-number">
        <span data-target="18" data-suffix="+">18+</span>
      </span>
      <span class="stat-label">Anos de Experiência</span>
    </div>
    <div class="stat-item">
      <span class="stat-number">
        <span data-target="72" data-suffix="%">72%</span>
      </span>
      <span class="stat-label">Técnicos Nacionais</span>
    </div>
    <div class="stat-item">
      <span class="stat-number">
        <span data-target="4">4</span>
      </span>
      <span class="stat-label">Países de Operação</span>
    </div>
    <div class="stat-item">
      <span class="stat-number">
        <span data-target="15" data-suffix="+">15+</span>
      </span>
      <span class="stat-label">Anos de Exp. dos Técnicos</span>
    </div>
  </div>
</div>


<!-- ══════════════════════════════════════════
     SOBRE NÓS
══════════════════════════════════════════ -->
<section id="about">
  <div class="container">
    <div class="about-grid">

      <div class="about-visual reveal">
        <div class="about-image-wrap">
          <img src="assets/images/about.jpg"
               onerror="this.style.display='none'"
               alt="ENAGOL no terreno" loading="lazy">
          <!-- Fallback visual when no image -->
          <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;padding:48px;">
            <?php echo svgIcon('industry', 96, 'rgba(255,255,255,0.15)'); ?>
          </div>
        </div>
        <div class="about-badge-float">
          <span class="big">2008</span>
          <span class="small">Ano de Fundação</span>
        </div>
      </div>

      <div class="about-content reveal reveal-delay-1">
        <span class="section-label">Quem Somos</span>
        <h2>Uma empresa angolana ao serviço da indústria energética</h2>
        <p>
          A ENAGOL — Energias de Angola, Lda é uma empresa angolana privada especializada
          na identificação de soluções inovadoras, funcionais e fiáveis para os sectores
          de petróleo, gás e energia. Com sede em Luanda, operamos desde 2008 com rigor
          técnico e compromisso com a excelência.
        </p>
        <p>
          A nossa equipa é constituída por técnicos angolanos e expatriados altamente
          qualificados, certificados segundo as normas internacionais mais exigentes.
          Todos os nossos peritos têm mais de 15 anos de experiência no terreno.
        </p>
        <p>
          Aprovados pela AREA para importar fontes até 150 curies, a nossa capacidade
          técnica e operacional posiciona-nos como parceiro de referência na região.
        </p>

        <div class="about-tags">
          <span class="about-tag">Aprovado AREA</span>
          <span class="about-tag">FROSIO Certificado</span>
          <span class="about-tag">NACE Certificado</span>
          <span class="about-tag">API 650</span>
          <span class="about-tag">ISO Normas</span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     MISSÃO & VISÃO
══════════════════════════════════════════ -->
<section id="mv">
  <div class="container">
    <div class="section-header centered reveal">
      <span class="section-label">Propósito</span>
      <h2 style="color:#fff;">Missão e Visão</h2>
    </div>

    <div class="mv-grid">
      <div class="mv-card reveal reveal-delay-1">
        <div class="mv-icon"><?php echo svgIcon('target'); ?></div>
        <h3>Missão</h3>
        <p>
          Satisfazer plenamente as necessidades dos nossos clientes com soluções
          inovadoras, sustentáveis e tecnológicas que acrescentem valor às suas
          operações, respeitando os mais elevados padrões de qualidade e segurança.
        </p>
      </div>

      <div class="mv-card reveal reveal-delay-2">
        <div class="mv-icon"><?php echo svgIcon('eye'); ?></div>
        <h3>Visão</h3>
        <p>
          Contribuir para o aumento da riqueza nacional, participando nos processos
          de exploração de recursos naturais de forma responsável e transparente,
          dotando os técnicos angolanos dos conhecimentos técnicos e científicos
          necessários para esse fim.
        </p>
      </div>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     SERVIÇOS
══════════════════════════════════════════ -->
<section id="services">
  <div class="container">
    <div class="section-header centered reveal">
      <span class="section-label">O Que Fazemos</span>
      <h2>Os Nossos Serviços</h2>
      <p>
        Oferecemos uma gama completa de serviços de inspecção e energia,
        garantindo soluções técnicas de excelência para os sectores mais exigentes.
      </p>
    </div>

    <div class="services-grid">
      <?php
      $services = $db ? getServices() : [];
      if (empty($services)) $services = $defaultServices;

      $icons = ['ndt' => 'scan', 'pipe' => 'pipe', 'coating' => 'layers', 'lifting' => 'crane', 'emi' => 'zap', 'qa' => 'shield-check'];
      $delays = ['', 'reveal-delay-1', 'reveal-delay-2', 'reveal-delay-3', 'reveal-delay-1', 'reveal-delay-2'];

      foreach ($services as $i => $svc):
        $iconKey = $svc['icon'] ?? 'shield-check';
        $svgKey  = $icons[$iconKey] ?? $iconKey;
        $delay   = $delays[$i % count($delays)];
      ?>
      <div class="service-card reveal <?php echo $delay; ?>">
        <div class="service-icon"><?php echo svgIcon($svgKey); ?></div>
        <h3><?php echo htmlspecialchars($svc['title']); ?></h3>
        <p><?php echo htmlspecialchars($svc['desc']); ?></p>
        <a href="#contact" class="service-link">
          Saber mais <?php echo svgIcon('arrow-right'); ?>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     ANGOLANIZAÇÃO
══════════════════════════════════════════ -->
<section id="angolanization">
  <div class="container">
    <div class="angola-grid">

      <div class="reveal">
        <span class="section-label">Programa de Angolanização</span>
        <h2>Comprometidos com o Desenvolvimento Nacional</h2>
        <p>
          O nosso programa de Angolanização reflecte o compromisso profundo com
          o desenvolvimento do capital humano angolano. Investimos continuamente
          na formação e certificação dos nossos técnicos nacionais.
        </p>
        <p>
          Com 72% de colaboradores nacionais, somos um exemplo de como uma empresa
          pode crescer e prosperar enquanto contribui directamente para o fortalecimento
          da mão-de-obra especializada angolana.
        </p>

        <div class="angola-stats">
          <div class="angola-stat-row">
            <span class="angola-stat-dot national"></span>
            <span class="pct">72%</span>
            <span class="txt">Técnicos Nacionais</span>
          </div>
          <div class="angola-stat-row">
            <span class="angola-stat-dot expat"></span>
            <span class="pct">28%</span>
            <span class="txt">Expatriados</span>
          </div>
        </div>

        <div class="operations-list" style="margin-top:36px;">
          <?php
          $countries = [
            ['Angola',     'map-pin'],
            ['Namíbia',    'map-pin'],
            ['Maurícias',  'map-pin'],
            ['Moçambique', 'map-pin'],
          ];
          foreach ($countries as [$country, $ic]):
          ?>
          <div class="op-item">
            <?php echo svgIcon($ic); ?>
            <?php echo $country; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="angola-chart reveal reveal-delay-1">
        <svg class="donut-chart" role="img" aria-label="72% técnicos nacionais"></svg>
        <div class="donut-center">
          <span class="big">72%</span>
          <span class="label">Nacionais</span>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     PORQUÊ ENAGOL
══════════════════════════════════════════ -->
<section id="why">
  <div class="container">
    <div class="section-header centered reveal">
      <span class="section-label">As Nossas Vantagens</span>
      <h2 style="color:#fff;">Porquê Escolher a ENAGOL?</h2>
    </div>

    <div class="why-grid">
      <?php
      $whyItems = [
        ['icon' => 'certificate', 'title' => 'Certificações Internacionais',     'desc' => 'Todos os técnicos certificados segundo as normas mais exigentes: FROSIO, NACE, ICorr, BGAS, SSPC.'],
        ['icon' => 'clock',       'title' => 'Resposta em Tempo Récorde',        'desc' => 'Capacidade de responder às necessidades dos clientes com agilidade, sem comprometer os padrões de qualidade.'],
        ['icon' => 'users',       'title' => 'Parceria com Stakeholders',        'desc' => 'Para a ENAGOL, os clientes não são apenas alvos — são parceiros estratégicos de longo prazo.'],
        ['icon' => 'leaf',        'title' => 'Responsabilidade Ambiental',       'desc' => 'Respeito pelo ambiente e pelos nossos técnicos em todas as operações e projectos realizados.'],
      ];
      foreach ($whyItems as $i => $item):
      ?>
      <div class="why-card reveal reveal-delay-<?php echo $i + 1; ?>">
        <div class="why-icon"><?php echo svgIcon($item['icon']); ?></div>
        <h4><?php echo $item['title']; ?></h4>
        <p><?php echo $item['desc']; ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     CLIENTES
══════════════════════════════════════════ -->
<section id="clients">
  <div class="container">
    <div class="section-header centered reveal">
      <span class="section-label">Os Nossos Clientes</span>
      <h2>Confiança que se Conquista</h2>
      <p>Trabalhamos com uma vasta gama de clientes nos sectores de petróleo, gás e energia em Angola e na região.</p>
    </div>
  </div>

  <div class="clients-track reveal">
    <div class="clients-slide">
      <?php
      $clientNames = [
        'Sonangol', 'BP Angola', 'TotalEnergies', 'Chevron', 'ENI Angola',
        'Esso Angola', 'Halliburton', 'Schlumberger', 'Baker Hughes', 'Technip',
        'Saipem', 'Subsea 7', 'Wood Group', 'Petrofac', 'Sonangol',
        'BP Angola', 'TotalEnergies', 'Chevron', 'ENI Angola', 'Esso Angola',
        'Halliburton', 'Schlumberger', 'Baker Hughes', 'Technip', 'Saipem',
      ];
      foreach ($clientNames as $name):
      ?>
      <div class="client-logo"><?php echo htmlspecialchars($name); ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     CONTACTO
══════════════════════════════════════════ -->
<section id="contact">
  <div class="container">
    <div class="contact-grid">

      <div class="contact-info reveal">
        <span class="section-label">Fale Connosco</span>
        <h2 style="color:#fff;">Pronto para<br>trabalhar connosco?</h2>
        <p>
          Entre em contacto com a nossa equipa. Respondemos a todas as
          solicitações com brevidade e profissionalismo.
        </p>

        <div class="contact-details">
          <div class="contact-detail">
            <div class="cd-icon"><?php echo svgIcon('map-pin'); ?></div>
            <div class="cd-text">
              <span class="label">Morada</span>
              <span class="value">Rua Hélder Neto 51/53<br>Bairro Alvalade, Luanda — Angola</span>
            </div>
          </div>
          <div class="contact-detail">
            <div class="cd-icon"><?php echo svgIcon('phone'); ?></div>
            <div class="cd-text">
              <span class="label">Telefone</span>
              <a href="tel:+244226430011" class="value">(+244) 226 430 011</a>
            </div>
          </div>
          <div class="contact-detail">
            <div class="cd-icon"><?php echo svgIcon('mail'); ?></div>
            <div class="cd-text">
              <span class="label">Email</span>
              <a href="mailto:geral@enagol.co.ao" class="value">geral@enagol.co.ao</a>
            </div>
          </div>
          <div class="contact-detail">
            <div class="cd-icon"><?php echo svgIcon('globe'); ?></div>
            <div class="cd-text">
              <span class="label">Website</span>
              <span class="value">www.enagol.co.ao</span>
            </div>
          </div>
        </div>
      </div>

      <div class="contact-form-wrap reveal reveal-delay-1">
        <p class="form-title">Envie-nos uma Mensagem</p>

        <form id="contactForm" novalidate>
          <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">

          <div class="form-row">
            <div class="form-group">
              <label for="f_name">Nome *</label>
              <input type="text" id="f_name" name="name" placeholder="O seu nome" required>
            </div>
            <div class="form-group">
              <label for="f_email">Email *</label>
              <input type="email" id="f_email" name="email" placeholder="email@empresa.com" required>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="f_phone">Telefone</label>
              <input type="tel" id="f_phone" name="phone" placeholder="+244 ...">
            </div>
            <div class="form-group">
              <label for="f_subject">Assunto *</label>
              <select id="f_subject" name="subject" required>
                <option value="">Seleccione...</option>
                <option>Ensaios Não Destrutivos</option>
                <option>Inspecção de Tubulares</option>
                <option>Inspecção de Revestimento</option>
                <option>Inspecção de Elevação</option>
                <option>Inspecção Electro-Magnética</option>
                <option>QA/QC e Energia</option>
                <option>Parceria Comercial</option>
                <option>Outro</option>
              </select>
            </div>
          </div>

          <div class="form-group">
            <label for="f_message">Mensagem *</label>
            <textarea id="f_message" name="message" placeholder="Descreva a sua necessidade..." required></textarea>
          </div>

          <button type="submit" class="btn btn-primary form-submit">
            <?php echo svgIcon('send'); ?>
            Enviar Mensagem
          </button>

          <div class="form-msg"></div>
        </form>
      </div>

    </div>
  </div>
</section>


<!-- ══════════════════════════════════════════
     FOOTER
══════════════════════════════════════════ -->
<footer id="footer">
  <div class="container">
    <div class="footer-top">

      <div class="footer-brand">
        <a href="#" class="logo">
          <img src="assets/images/logo-white.png"
               onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
               alt="ENAGOL" style="height:40px;">
          <span class="logo-text" style="display:none;color:#fff;">enagol</span>
        </a>
        <p>
          Empresa angolana especializada em soluções técnicas inovadoras
          para os sectores de petróleo, gás e energia desde 2008.
        </p>
        <div class="footer-socials">
          <a href="#" class="social-btn" aria-label="LinkedIn">
            <?php echo svgIcon('linkedin'); ?>
          </a>
          <a href="#" class="social-btn" aria-label="Facebook">
            <?php echo svgIcon('facebook'); ?>
          </a>
          <a href="#" class="social-btn" aria-label="Email">
            <?php echo svgIcon('mail'); ?>
          </a>
        </div>
      </div>

      <div class="footer-col">
        <h5>Empresa</h5>
        <ul>
          <li><a href="#about">Sobre a ENAGOL</a></li>
          <li><a href="#mv">Missão e Visão</a></li>
          <li><a href="#angolanization">Angolanização</a></li>
          <li><a href="#clients">Clientes</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Serviços</h5>
        <ul>
          <li><a href="#services">Ensaios NDT</a></li>
          <li><a href="#services">Inspecção Tubular</a></li>
          <li><a href="#services">Revestimento e Pintura</a></li>
          <li><a href="#services">Inspecção de Elevação</a></li>
          <li><a href="#services">Inspecção EMI</a></li>
          <li><a href="#services">QA/QC e Energia</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h5>Contactos</h5>
        <ul>
          <li><a href="mailto:geral@enagol.co.ao">geral@enagol.co.ao</a></li>
          <li><a href="tel:+244226430011">(+244) 226 430 011</a></li>
          <li><a href="#contact">Rua Hélder Neto 51/53</a></li>
          <li><a href="#contact">Alvalade, Luanda, Angola</a></li>
        </ul>
      </div>

    </div>

    <div class="footer-bottom">
      <p class="footer-copy">
        &copy; <?php echo date('Y'); ?> ENAGOL — Energias de Angola, Lda. Todos os direitos reservados.
      </p>
      <div class="footer-legal">
        <a href="#">Política de Privacidade</a>
        <a href="#">Termos de Utilização</a>
        <button onclick="document.getElementById('cookie-banner').style.display='block'"
                style="background:none;border:none;cursor:pointer;font-size:0.8rem;color:rgba(255,255,255,0.25);font-family:inherit;transition:color 0.2s;"
                onmouseover="this.style.color='rgba(255,255,255,0.6)'"
                onmouseout="this.style.color='rgba(255,255,255,0.25)'">
          Configurar Cookies
        </button>
      </div>
    </div>
  </div>
</footer>


<!-- ══════════════════════════════════════════
     COOKIE BANNER
══════════════════════════════════════════ -->
<div id="cookie-banner" role="dialog" aria-label="Aviso de Cookies">
  <p>
    Utilizamos cookies para melhorar a sua experiência no nosso site.
    Ao continuar a navegar, aceita a nossa utilização de cookies.
  </p>
  <div class="cookie-actions">
    <button class="cookie-btn accept">Aceitar Todos</button>
    <button class="cookie-btn reject">Recusar Não Essenciais</button>
  </div>
</div>


<script src="assets/js/main.js"></script>
</body>
</html>

<?php
/* ── SVG Icon helper ── */
function svgIcon(string $name, int $size = 20, string $color = 'currentColor'): string {
  $icons = [
    'arrow-right'   => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
    'mail'          => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
    'chevron-down'  => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
    'target'        => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
    'eye'           => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>',
    'scan'          => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" y1="12" x2="17" y2="12"/></svg>',
    'pipe'          => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18v6H3z"/><path d="M3 12h2"/><path d="M19 12h2"/></svg>',
    'layers'        => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
    'crane'         => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="22" x2="12" y2="2"/><path d="M5 5h14"/><path d="M5 5l3 5"/><path d="M19 5l-7 9"/><path d="M8 14h8"/></svg>',
    'zap'           => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    'shield-check'  => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
    'map-pin'       => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    'phone'         => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.18h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
    'globe'         => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
    'send'          => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
    'certificate'   => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
    'clock'         => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    'users'         => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'leaf'          => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>',
    'industry'      => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/></svg>',
    'linkedin'      => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>',
    'facebook'      => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>',
  ];
  return $icons[$name] ?? $icons['shield-check'];
}
?>
