<?php
// Landing Page Pex Tour
// Arquivo pronto para publicar como index.php.
// Ajuste o número do WhatsApp abaixo, se necessário.
$whatsapp = '5571992563716';
$email = 'jamesonmonteiro4@gmail.com';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pex Tour | Passeios, Excursões, Turismo, Diversão e Cultura na Bahia</title>
  <meta name="description" content="Passeios turísticos em Salvador e Bahia com guia credenciado. Morro de São Paulo, Península de Maraú, Taipu de Fora, Barra Grande, City Tour Panorâmico, Praia do Forte, Itaparica e Frades.">
  <meta name="theme-color" content="#008bb7">

  <meta property="og:title" content="Pex Tour | Diversão e Cultura">
  <meta property="og:description" content="Reserve passeios inesquecíveis pela Bahia com guia credenciado, conforto e atendimento pelo WhatsApp.">
  <meta property="og:image" content="https://pextour.bacuridigital.com/assets/og-pextour.jpg">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="pt_BR">

  <link rel="icon" href="assets/logo-pextour.jpg">
  <style>
    :root {
      --azul-profundo: #053047;
      --azul: #007fa8;
      --azul-claro: #12c7ee;
      --verde: #29b66f;
      --amarelo: #ffc83d;
      --laranja: #ff8a00;
      --areia: #fff5df;
      --branco: #ffffff;
      --texto: #18313d;
      --muted: #60727b;
      --card: rgba(255, 255, 255, .86);
      --sombra: 0 24px 70px rgba(4, 39, 56, .22);
      --raio: 28px;
      --header-h: 82px;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: calc(var(--header-h) + 22px);
    }

    body {
      margin: 0;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      color: var(--texto);
      background:
        radial-gradient(circle at top left, rgba(18, 199, 238, .18), transparent 34rem),
        linear-gradient(180deg, #effcff 0%, #ffffff 38%, #fff8ec 100%);
      overflow-x: hidden;
    }

    a {
      color: inherit;
      text-decoration: none;
    }

    img {
      max-width: 100%;
      display: block;
    }

    .container {
      width: min(1160px, calc(100% - 32px));
      margin-inline: auto;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 50;
      height: var(--header-h);
      display: flex;
      align-items: center;
      backdrop-filter: blur(18px);
      background: rgba(255, 255, 255, .78);
      border-bottom: 1px solid rgba(0, 127, 168, .12);
    }

    .nav {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: max-content;
      font-weight: 700;
      letter-spacing: -.04em;
      color: var(--azul-profundo);
    }

    .brand-mark {
      width: 56px;
      height: 56px;
      border-radius: 18px;
      object-fit: cover;
      border: 3px solid #fff;
      box-shadow: 0 12px 28px rgba(0, 127, 168, .24);
      background: #fff;
    }

    .brand strong {
      display: block;
      font-size: 1.28rem;
      line-height: 1;
    }

    .brand span {
      display: block;
      margin-top: 3px;
      font-size: .76rem;
      letter-spacing: .12em;
      color: var(--azul);
      text-transform: uppercase;
      font-weight: 700;
    }

    .menu {
      display: flex;
      align-items: center;
      gap: 4px;
      padding: 6px;
      border: 1px solid rgba(0, 127, 168, .13);
      border-radius: 999px;
      background: rgba(255, 255, 255, .65);
    }

    .menu a {
      padding: 10px 14px;
      border-radius: 999px;
      color: #39535f;
      font-size: .92rem;
      font-weight: 700;
      transition: .2s ease;
    }

    .menu a:hover {
      color: var(--azul-profundo);
      background: rgba(18, 199, 238, .12);
    }

    .nav-cta {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      padding: 13px 18px;
      border-radius: 999px;
      color: #073143;
      background: linear-gradient(135deg, var(--amarelo), #fff08c);
      font-weight: 700;
      box-shadow: 0 14px 34px rgba(255, 138, 0, .22);
      position: relative;
      overflow: hidden;
      white-space: nowrap;
    }

    .nav-cta::after,
    .btn-primary::after {
      content: "";
      position: absolute;
      inset: -60% auto -60% -90%;
      width: 44%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,.88), transparent);
      transform: skewX(-22deg);
      animation: brilho 3.4s ease-in-out infinite;
    }

    @keyframes brilho {
      0%, 46% { left: -90%; }
      72%, 100% { left: 145%; }
    }

    .mobile-toggle {
      display: none;
      border: 0;
      background: var(--azul-profundo);
      color: #fff;
      border-radius: 16px;
      padding: 12px 14px;
      font-weight: 700;
      cursor: pointer;
    }

    .hero {
      position: relative;
      min-height: calc(100svh - var(--header-h));
      display: grid;
      align-items: center;
      padding: 58px 0 46px;
      overflow: hidden;
    }

    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(90deg, rgba(4, 34, 51, .92) 0%, rgba(4, 34, 51, .64) 45%, rgba(4, 34, 51, .2) 100%),
        url("assets/hero-morro.jpg") center / cover no-repeat;
      transform: scale(1.02);
      z-index: -2;
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: auto 0 0 0;
      height: 180px;
      background: linear-gradient(0deg, #effcff 0%, transparent 100%);
      z-index: -1;
    }

    .hero-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.04fr) minmax(320px, .68fr);
      gap: 34px;
      align-items: center;
    }

    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 9px 13px;
      border-radius: 999px;
      color: #eaffff;
      background: rgba(255, 255, 255, .14);
      border: 1px solid rgba(255, 255, 255, .22);
      backdrop-filter: blur(10px);
      font-size: .86rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .hero h1 {
      margin: 18px 0 16px;
      max-width: 760px;
      color: #fff;
      font-size: clamp(2.9rem, 7vw, 6.4rem);
      line-height: .88;
      letter-spacing: -.07em;
    }

    .hero h1 span {
      color: var(--amarelo);
      text-shadow: 0 14px 34px rgba(255, 200, 61, .18);
    }

    .hero p {
      max-width: 650px;
      color: rgba(255, 255, 255, .86);
      font-size: clamp(1.05rem, 2vw, 1.28rem);
      line-height: 1.7;
      margin: 0;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 13px;
      margin-top: 30px;
    }

    .btn {
      min-height: 52px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      border-radius: 999px;
      padding: 15px 22px;
      border: 0;
      font-weight: 700;
      cursor: pointer;
      transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .btn:hover {
      transform: translateY(-2px);
    }

    .btn-primary {
      position: relative;
      overflow: hidden;
      color: #062d3f;
      background: linear-gradient(135deg, var(--amarelo), #fff18f);
      box-shadow: 0 18px 46px rgba(255, 200, 61, .28);
    }

    .btn-secondary {
      color: #fff;
      background: rgba(255, 255, 255, .15);
      border: 1px solid rgba(255, 255, 255, .26);
      backdrop-filter: blur(10px);
    }

    .trust-strip {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
      margin-top: 30px;
      max-width: 760px;
    }

    .trust-card {
      padding: 15px;
      border-radius: 22px;
      color: #fff;
      background: rgba(255, 255, 255, .13);
      border: 1px solid rgba(255, 255, 255, .18);
      backdrop-filter: blur(12px);
    }

    .trust-card b {
      display: block;
      font-size: 1rem;
      margin-bottom: 3px;
    }

    .trust-card small {
      color: rgba(255, 255, 255, .74);
      line-height: 1.35;
    }

    .booking-card {
      border-radius: var(--raio);
      padding: 22px;
      background: rgba(255, 255, 255, .92);
      box-shadow: var(--sombra);
      border: 1px solid rgba(255, 255, 255, .7);
      backdrop-filter: blur(18px);
    }

    .booking-card .logo-box {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px;
      border-radius: 24px;
      background: linear-gradient(135deg, rgba(18,199,238,.12), rgba(255,200,61,.22));
      margin-bottom: 18px;
    }

    .booking-card .logo-box img {
      width: 94px;
      height: 72px;
      border-radius: 18px;
      object-fit: cover;
      background: #fff;
      border: 3px solid #fff;
    }

    .booking-card h2 {
      margin: 0;
      color: var(--azul-profundo);
      font-size: 1.38rem;
      letter-spacing: -.035em;
    }

    .booking-card .mini {
      margin: 4px 0 0;
      color: var(--muted);
      font-size: .92rem;
      line-height: 1.45;
    }

    .form-grid {
      display: grid;
      gap: 12px;
    }

    .field label {
      display: block;
      margin: 0 0 6px;
      color: #38515d;
      font-size: .82rem;
      font-weight: 700;
    }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      min-height: 48px;
      padding: 13px 14px;
      border: 1px solid rgba(0, 127, 168, .2);
      border-radius: 16px;
      color: var(--azul-profundo);
      outline: 0;
      background: rgba(255,255,255,.92);
      font: inherit;
      transition: .2s ease;
    }

    .field textarea {
      min-height: 82px;
      resize: vertical;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      border-color: var(--azul-claro);
      box-shadow: 0 0 0 4px rgba(18, 199, 238, .13);
    }

    .booking-card button {
      width: 100%;
      margin-top: 4px;
    }

    section {
      padding: 76px 0;
    }

    .section-head {
      display: grid;
      grid-template-columns: minmax(0, .8fr) minmax(240px, .4fr);
      gap: 24px;
      align-items: end;
      margin-bottom: 32px;
    }

    .kicker {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      color: var(--azul);
      font-size: .84rem;
      font-weight: 700;
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    .section-head h2 {
      margin: 10px 0 0;
      color: var(--azul-profundo);
      font-size: clamp(2rem, 4vw, 3.25rem);
      line-height: 1;
      letter-spacing: -.055em;
    }

    .section-head p {
      margin: 0;
      color: var(--muted);
      line-height: 1.65;
      font-weight: 650;
    }

    .destinos-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 18px;
    }

    .destino-card {
      position: relative;
      min-height: 438px;
      overflow: hidden;
      border-radius: var(--raio);
      background: #ddd;
      box-shadow: 0 20px 55px rgba(4, 39, 56, .16);
      isolation: isolate;
    }

    .destino-card img {
      width: 100%;
      height: 100%;
      position: absolute;
      inset: 0;
      object-fit: cover;
      transition: transform .5s ease;
      z-index: -2;
    }

    .destino-card::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(0,0,0,.04), rgba(3,31,47,.78) 68%, rgba(3,31,47,.92));
      z-index: -1;
    }

    .destino-card:hover img {
      transform: scale(1.06);
    }

    .destino-content {
      min-height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      padding: 22px;
      color: #fff;
    }

    .tag {
      align-self: flex-start;
      display: inline-flex;
      padding: 8px 10px;
      border-radius: 999px;
      color: #073143;
      background: var(--amarelo);
      font-size: .75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
    }

    .destino-card h3 {
      margin: 13px 0 8px;
      font-size: 1.45rem;
      line-height: 1.08;
      letter-spacing: -.035em;
    }

    .destino-card p {
      margin: 0;
      color: rgba(255,255,255,.78);
      line-height: 1.55;
      font-weight: 650;
      font-size: .95rem;
    }

    .destino-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 16px;
    }

    .destino-meta span {
      padding: 8px 10px;
      border-radius: 999px;
      background: rgba(255,255,255,.14);
      border: 1px solid rgba(255,255,255,.18);
      font-size: .78rem;
      font-weight: 850;
    }

    .experience {
      background:
        linear-gradient(135deg, rgba(5,48,71,.97), rgba(0,127,168,.88)),
        url("assets/grupo-salvador.jpg") center / cover no-repeat;
      color: #fff;
      border-radius: 44px;
      padding: 46px;
      display: grid;
      grid-template-columns: minmax(0, .9fr) minmax(280px, .55fr);
      gap: 28px;
      overflow: hidden;
      box-shadow: var(--sombra);
    }

    .experience h2 {
      margin: 0 0 14px;
      font-size: clamp(2rem, 4vw, 3.1rem);
      line-height: 1.03;
      letter-spacing: -.055em;
    }

    .experience p {
      margin: 0;
      color: rgba(255,255,255,.82);
      line-height: 1.7;
      font-size: 1.04rem;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-top: 26px;
    }

    .feature {
      padding: 16px;
      border-radius: 24px;
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.18);
    }

    .feature b {
      display: block;
      margin-bottom: 4px;
    }

    .feature small {
      color: rgba(255,255,255,.75);
      line-height: 1.45;
    }

    .poster-card {
      align-self: stretch;
      border-radius: 32px;
      overflow: hidden;
      background: #fff;
      padding: 10px;
      transform: rotate(1.2deg);
      box-shadow: 0 28px 60px rgba(0,0,0,.26);
    }

    .poster-card img {
      width: 100%;
      height: 100%;
      max-height: 560px;
      object-fit: cover;
      border-radius: 24px;
    }

    .gallery-grid {
      display: grid;
      grid-template-columns: 1.2fr .8fr .8fr;
      grid-auto-rows: 250px;
      gap: 16px;
    }

    .gallery-item {
      position: relative;
      overflow: hidden;
      border-radius: 30px;
      box-shadow: 0 18px 44px rgba(4, 39, 56, .14);
    }

    .gallery-item:first-child {
      grid-row: span 2;
    }

    .gallery-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .5s ease;
    }

    .gallery-item:hover img {
      transform: scale(1.05);
    }

    .gallery-item span {
      position: absolute;
      left: 16px;
      bottom: 16px;
      padding: 9px 12px;
      border-radius: 999px;
      background: rgba(255,255,255,.86);
      color: var(--azul-profundo);
      font-weight: 700;
      font-size: .86rem;
      backdrop-filter: blur(8px);
    }

    .steps {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 16px;
    }

    .step {
      padding: 22px;
      border-radius: 28px;
      background: #fff;
      box-shadow: 0 16px 40px rgba(4, 39, 56, .09);
      border: 1px solid rgba(0, 127, 168, .10);
    }

    .step .num {
      width: 44px;
      height: 44px;
      display: grid;
      place-items: center;
      border-radius: 15px;
      margin-bottom: 18px;
      background: linear-gradient(135deg, var(--azul-claro), var(--verde));
      color: #fff;
      font-weight: 700;
    }

    .step h3 {
      margin: 0 0 8px;
      color: var(--azul-profundo);
      letter-spacing: -.03em;
    }

    .step p {
      margin: 0;
      color: var(--muted);
      line-height: 1.55;
      font-weight: 650;
      font-size: .95rem;
    }

    .cta-band {
      position: relative;
      overflow: hidden;
      border-radius: 44px;
      padding: 48px;
      color: #fff;
      background:
        linear-gradient(120deg, rgba(5,48,71,.96), rgba(0,127,168,.76)),
        url("assets/porto-barra.jpg") center / cover no-repeat;
      box-shadow: var(--sombra);
    }

    .cta-band h2 {
      margin: 0;
      max-width: 760px;
      font-size: clamp(2rem, 5vw, 4rem);
      line-height: .98;
      letter-spacing: -.06em;
    }

    .cta-band p {
      max-width: 690px;
      margin: 15px 0 28px;
      color: rgba(255,255,255,.83);
      line-height: 1.7;
      font-weight: 650;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      margin-top: 28px;
    }

    .contact-card {
      padding: 18px;
      border-radius: 24px;
      background: rgba(255,255,255,.12);
      border: 1px solid rgba(255,255,255,.18);
      backdrop-filter: blur(12px);
    }

    .contact-card b {
      display: block;
      margin-bottom: 5px;
    }

    .contact-card span {
      color: rgba(255,255,255,.76);
      font-weight: 650;
    }

    .faq-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
    }

    details {
      padding: 20px;
      border-radius: 24px;
      background: #fff;
      border: 1px solid rgba(0, 127, 168, .10);
      box-shadow: 0 14px 32px rgba(4,39,56,.07);
    }

    summary {
      cursor: pointer;
      color: var(--azul-profundo);
      font-weight: 700;
    }

    details p {
      color: var(--muted);
      line-height: 1.6;
      margin: 12px 0 0;
      font-weight: 650;
    }

    footer {
      padding: 34px 0 96px;
      color: #59707a;
      text-align: center;
      font-weight: 650;
    }

    .whatsapp-float {
      position: fixed;
      right: 18px;
      bottom: 18px;
      z-index: 60;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 18px;
      border-radius: 999px;
      color: #fff;
      background: linear-gradient(135deg, #16c064, #0a9e4e);
      box-shadow: 0 18px 42px rgba(22, 192, 100, .35);
      font-weight: 700;
    }

    .reveal {
      opacity: 0;
      transform: translateY(20px);
      transition: .7s ease;
    }

    .reveal.show {
      opacity: 1;
      transform: translateY(0);
    }

    @media (max-width: 980px) {
      :root {
        --header-h: 74px;
      }

      .topbar {
        height: auto;
        min-height: var(--header-h);
      }

      .nav {
        padding: 10px 0;
      }

      .mobile-toggle {
        display: inline-flex;
      }

      .menu,
      .nav-cta {
        display: none;
      }

      .nav.open {
        align-items: flex-start;
      }

      .nav.open .menu {
        position: absolute;
        left: 16px;
        right: 16px;
        top: 76px;
        display: grid;
        border-radius: 24px;
        padding: 10px;
        background: rgba(255,255,255,.96);
        box-shadow: var(--sombra);
      }

      .nav.open .menu a {
        padding: 14px 16px;
      }

      .hero-grid,
      .section-head,
      .experience {
        grid-template-columns: 1fr;
      }

      .hero {
        padding-top: 40px;
      }

      .hero::before {
        background:
          linear-gradient(180deg, rgba(4, 34, 51, .90), rgba(4, 34, 51, .58)),
          url("assets/hero-morro.jpg") center / cover no-repeat;
      }

      .trust-strip,
      .destinos-grid,
      .steps,
      .contact-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .gallery-grid {
        grid-template-columns: 1fr 1fr;
      }

      .gallery-item:first-child {
        grid-row: span 1;
      }

      .poster-card {
        transform: none;
      }
    }

    @media (max-width: 640px) {
      .container {
        width: min(100% - 22px, 1160px);
      }

      .brand-mark {
        width: 48px;
        height: 48px;
        border-radius: 15px;
      }

      .brand strong {
        font-size: 1.05rem;
      }

      .brand span {
        font-size: .66rem;
      }

      .hero {
        min-height: auto;
        padding: 38px 0 28px;
      }

      .hero h1 {
        font-size: clamp(2.55rem, 17vw, 4.2rem);
      }

      .hero p {
        font-size: 1rem;
      }

      .hero-actions {
        display: grid;
      }

      .trust-strip,
      .destinos-grid,
      .features,
      .gallery-grid,
      .steps,
      .contact-grid,
      .faq-grid {
        grid-template-columns: 1fr;
      }

      .booking-card,
      .experience,
      .cta-band {
        border-radius: 28px;
        padding: 20px;
      }

      section {
        padding: 52px 0;
      }

      .destino-card {
        min-height: 380px;
      }

      .gallery-grid {
        grid-auto-rows: 230px;
      }

      .whatsapp-float {
        left: 14px;
        right: 14px;
        justify-content: center;
        bottom: 14px;
      }

      footer {
        padding-bottom: 90px;
      }
    }
    .brand strong {
        font-size: xx-large;
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="container nav" id="nav">
      <a class="brand" href="#inicio" aria-label="Pex Tour">
        <!-- <img class="brand-mark" src="assets/logo-pextour.jpg" alt="Logo Pex Tour"> -->
        <span>
          <strong>PEX TOUR</strong>
          <span style="font-weight:700; font-size:small">Passeios, Excursões e Turismo</span>
        </span>
      </a>

      <nav class="menu" aria-label="Menu principal">
        <a href="#passeios">Passeios</a>
        <a href="#experiencia">Experiência</a>
        <a href="#galeria">Galeria</a>
        <a href="#reserva">Reserva</a>
        <a href="#duvidas">Dúvidas</a>
      </nav>

      <a class="nav-cta" href="https://wa.me/<?php echo $whatsapp; ?>?text=Ol%C3%A1%2C%20Pex%20Tour%21%20Quero%20fazer%20uma%20reserva." target="_blank" rel="noopener">Reservar agora</a>
      <button class="mobile-toggle" type="button" id="toggleMenu">☰ Menu</button>
    </div>
  </header>

  <main id="inicio">
    <section class="hero">
      <div class="container hero-grid">
        <div>
          <span class="eyebrow">🌴 Turismo Bahia - Guia credenciado</span>
          <h1>Viva passeios <span>inesquecíveis</span> com a Pex Tour.</h1>
          <p>
            Salvador, Morro de São Paulo, Península de Maraú, Taipu de Fora, Barra Grande, Praia do Forte, Itaparica e Frades em roteiros pensados para quem quer
            aproveitar cada momento com conforto, cultura, belas paisagens e atendimento próximo do início ao fim.
          </p>

          <div class="hero-actions">
            <a class="btn btn-primary" href="#reserva">📲 Solicitar reserva</a>
            <a class="btn btn-secondary" href="#passeios">Ver roteiros</a>
          </div>

          <div class="trust-strip">
            <div class="trust-card">
              <b>Busca no hotel</b>
              <small>Mais comodidade para começar e terminar o passeio com tranquilidade.</small>
            </div>
            <div class="trust-card">
              <b>Day Use</b>
              <small>Morro de São Paulo com saída 06:30h e retorno previsto 19:00h.</small>
            </div>
            <div class="trust-card">
              <b>Guia credenciado</b>
              <small>Condução profissional para aproveitar melhor cada destino.</small>
            </div>
          </div>
        </div>

        <aside class="booking-card reveal" id="reserva">
          <div class="logo-box">
            <!-- <img src="assets/logo-pextour.jpg" alt="Pex Tour"> -->
            <div>
              <h2>Reserve pelo WhatsApp</h2>
              <p class="mini">Preencha os dados e envie sua solicitação direto para a equipe Pex Tour.</p>
            </div>
          </div>

          <form class="form-grid" id="bookingForm">
            <div class="field">
              <label for="nome">Seu nome</label>
              <input id="nome" name="nome" placeholder="Digite seu nome" required>
            </div>

            <div class="field">
              <label for="telefone">Seu WhatsApp</label>
              <input id="telefone" name="telefone" placeholder="(00) 00000-0000" required>
            </div>

            <div class="field">
              <label for="passeio">Passeio desejado</label>
              <select id="passeio" name="passeio" required>
                <option value="">Selecione um passeio</option>
                <option>Morro de São Paulo Day Use</option>
                <option>Península de Maraú / Taipu de Fora</option>
                <option>Barra Grande</option>
                <option>City Tour Panorâmico / Histórico</option>
                <option>Praia do Forte</option>
                <option>Itaparica e Frades</option>
                <option>Quero ajuda para escolher</option>
              </select>
            </div>

            <div class="field">
              <label for="data">Data desejada</label>
              <input id="data" name="data" type="date">
            </div>

            <div class="field">
              <label for="pessoas">Quantidade de pessoas</label>
              <input id="pessoas" name="pessoas" type="number" min="1" value="2">
            </div>

            <div class="field">
              <label for="hotel">Hotel / local de hospedagem</label>
              <input id="hotel" name="hotel" placeholder="Informe onde está hospedado">
            </div>

            <button class="btn btn-primary" type="submit">Enviar solicitação</button>
          </form>
        </aside>
      </div>
    </section>

    <section id="passeios">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="kicker">☀️ Roteiros em destaque</span>
            <h2>Escolha seu próximo dia de diversão e cultura.</h2>
          </div>
          <p>
            Passeios selecionados para unir belas paisagens, história, banho de mar, fotos memoráveis e a energia única da Bahia.
          </p>
        </div>

        <div class="destinos-grid">
          <article class="destino-card reveal">
            <img src="assets/hero-morro.jpg" alt="Praia paradisíaca em Morro de São Paulo">
            <div class="destino-content">
              <span class="tag">Day Use</span>
              <h3>Morro de São Paulo</h3>
              <p>Um dia para viver águas cristalinas, paisagens tropicais e a atmosfera de um dos destinos mais desejados da Bahia.</p>
              <div class="destino-meta">
                <span>Saída 06:30h</span>
                <span>Retorno 19:00h</span>
                <span>Busca no hotel</span>
              </div>
            </div>
          </article>

          <article class="destino-card reveal">
            <img src="assets/peninsula-marau.jpg" alt="Vista aérea da Península de Maraú e Taipu de Fora">
            <div class="destino-content">
              <span class="tag">Paraíso natural</span>
              <h3>Península de Maraú</h3>
              <p>Taipu de Fora, piscinas naturais, coqueirais e mar azul para quem busca um roteiro com visual cinematográfico.</p>
              <div class="destino-meta">
                <span>Taipu de Fora</span>
                <span>Piscinas naturais</span>
                <span>Litoral sul</span>
              </div>
            </div>
          </article>

          <article class="destino-card reveal">
            <img src="assets/barra-grande.jpg" alt="Vila de Barra Grande na Península de Maraú">
            <div class="destino-content">
              <span class="tag">Vila charmosa</span>
              <h3>Barra Grande</h3>
              <p>Um destino acolhedor na Península de Maraú, com ruas tranquilas, clima praiano, boa gastronomia e acesso a paisagens encantadoras.</p>
              <div class="destino-meta">
                <span>Vila turística</span>
                <span>Maraú</span>
                <span>Charme baiano</span>
              </div>
            </div>
          </article>

          <article class="destino-card reveal">
            <img src="assets/grupo-salvador.jpg" alt="City tour histórico em Salvador">
            <div class="destino-content">
              <span class="tag">Histórico</span>
              <h3>City Tour Panorâmico</h3>
              <p>Explore a rica história da cidade, igrejas, fortes, praças e cenários que revelam a alma de Salvador.</p>
              <div class="destino-meta">
                <span>Cultura</span>
                <span>Fotos</span>
                <span>Salvador</span>
              </div>
            </div>
          </article>

          <article class="destino-card reveal">
            <img src="assets/praia-forte.jpg" alt="Praia do Forte">
            <div class="destino-content">
              <span class="tag">Litoral Norte</span>
              <h3>Praia do Forte</h3>
              <p>Paisagem exuberante pelo litoral norte de Salvador, com possibilidade de visita ao Projeto Tamar.</p>
              <div class="destino-meta">
                <span>Natureza</span>
                <span>Projeto Tamar</span>
                <span>Opcional</span>
              </div>
            </div>
          </article>

          <article class="destino-card reveal">
            <img src="assets/frades.jpg" alt="Grupo em passeio turístico">
            <div class="destino-content">
              <span class="tag">Ilhas</span>
              <h3>Itaparica e Frades</h3>
              <p>Encante-se com a beleza, diversidade e águas tranquilas de dois destinos únicos da Baía de Todos-os-Santos.</p>
              <div class="destino-meta">
                <span>Mar</span>
                <span>Paisagens</span>
                <span>Experiência</span>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <section id="experiencia">
      <div class="container">
        <div class="experience reveal">
          <div>
            <span class="kicker" style="color:#fff;">✨ Por que ir com a Pex Tour?</span>
            <h2>Mais que transporte: uma experiência planejada para você aproveitar sem preocupação.</h2>
            <p>
              A Pex Tour combina roteiros turísticos, atendimento humanizado e guia credenciado para transformar seu passeio
              em uma lembrança especial. Da saída ao retorno, a proposta é simples: você curte, a equipe cuida do caminho.
            </p>

            <div class="features">
              <div class="feature">
                <b>🚐 Conforto no deslocamento</b>
                <small>Busca e retorno no hotel conforme disponibilidade do roteiro.</small>
              </div>
              <div class="feature">
                <b>📍 Roteiros estratégicos</b>
                <small>Pontos turísticos escolhidos para entregar beleza, cultura e boas fotos.</small>
              </div>
              <div class="feature">
                <b>🤝 Atendimento próximo</b>
                <small>Reserva rápida pelo WhatsApp e orientação antes do passeio.</small>
              </div>
              <div class="feature">
                <b>🌊 Bahia de verdade</b>
                <small>Praias, ilhas, história e paisagens que conectam você ao destino.</small>
              </div>
            </div>
          </div>

          <div class="poster-card">
            <img src="assets/cartaz-pextour.jpg" alt="Cartaz de passeios Pex Tour">
          </div>
        </div>
      </div>
    </section>

    <section id="galeria">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="kicker">📸 Momentos reais</span>
            <h2>Registros de passeios e paisagens para inspirar sua viagem.</h2>
          </div>
          <p>
            Cenários históricos, mar azul, Península de Maraú, Taipu de Fora, Barra Grande, grupos felizes e a energia de quem escolheu viver a Bahia com mais intensidade.
          </p>
        </div>

        <div class="gallery-grid">
          <figure class="gallery-item reveal">
            <img src="assets/hero-morro.jpg" alt="Praia paradisíaca">
            <span>Morro de São Paulo</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/grupo-salvador.jpg" alt="Grupo em Salvador">
            <span>City Tour</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/grupo-mercado.jpg" alt="Grupo turístico">
            <span>Experiência em grupo</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/van-tour.jpg" alt="Turistas em transporte">
            <span>Conforto no trajeto</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/porto-barra.jpg" alt="Porto da Barra">
            <span>Porto da Barra</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/peninsula-marau.jpg" alt="Península de Maraú vista do alto">
            <span>Península de Maraú</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/taipu-fora.jpg" alt="Taipu de Fora em Maraú">
            <span>Taipu de Fora</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/barra-grande.jpg" alt="Barra Grande na Península de Maraú">
            <span>Barra Grande</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/praia-marau-coqueiros.jpg" alt="Praia com coqueiros em Maraú">
            <span>Praias de Maraú</span>
          </figure>
          <figure class="gallery-item reveal">
            <img src="assets/piscinas-naturais-marau.jpg" alt="Piscinas naturais em Maraú">
            <span>Piscinas naturais</span>
          </figure>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="kicker">🧭 Como funciona</span>
            <h2>Reserve em poucos passos.</h2>
          </div>
          <p>
            O processo é direto para você sair da dúvida e garantir seu passeio com praticidade.
          </p>
        </div>

        <div class="steps">
          <div class="step reveal">
            <div class="num">1</div>
            <h3>Escolha o passeio</h3>
            <p>Selecione entre Morro de São Paulo, Península de Maraú, Taipu de Fora, Barra Grande, City Tour, Praia do Forte, Itaparica e Frades.</p>
          </div>
          <div class="step reveal">
            <div class="num">2</div>
            <h3>Chame no WhatsApp</h3>
            <p>Envie sua data, quantidade de pessoas e local de hospedagem para a equipe confirmar.</p>
          </div>
          <div class="step reveal">
            <div class="num">3</div>
            <h3>Receba orientação</h3>
            <p>A Pex Tour informa horários, ponto de encontro, disponibilidade e detalhes do roteiro.</p>
          </div>
          <div class="step reveal">
            <div class="num">4</div>
            <h3>Aproveite a Bahia</h3>
            <p>Curta paisagens, cultura e lazer com acompanhamento profissional durante a experiência.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="duvidas">
      <div class="container">
        <div class="section-head reveal">
          <div>
            <span class="kicker">❓ Dúvidas frequentes</span>
            <h2>Informações importantes antes da reserva.</h2>
          </div>
          <p>
            Para valores, vagas disponíveis e confirmação de datas, o atendimento é feito diretamente pelo WhatsApp.
          </p>
        </div>

        <div class="faq-grid">
          <details class="reveal" open>
            <summary>O passeio busca e deixa no hotel?</summary>
            <p>O cartaz informa busca e retorno no hotel. A confirmação depende do endereço informado e da disponibilidade do roteiro.</p>
          </details>
          <details class="reveal">
            <summary>Qual o horário do Day Use Morro de São Paulo?</summary>
            <p>A saída informada é 06:30h, com retorno previsto às 19:00h.</p>
          </details>
          <details class="reveal">
            <summary>A visita ao Projeto Tamar está incluída?</summary>
            <p>No roteiro de Praia do Forte, a visita ao Projeto Tamar aparece como opcional. Confirme os detalhes no atendimento.</p>
          </details>
          <details class="reveal">
            <summary>Tem passeio para Península de Maraú e Taipu de Fora?</summary>
            <p>Sim. A página agora destaca esse roteiro com imagens de Taipu de Fora, praias, coqueirais e piscinas naturais. Consulte disponibilidade e valores pelo WhatsApp.</p>
          </details>
          <details class="reveal">
            <summary>Barra Grande faz parte dos trajetos?</summary>
            <p>Sim. Barra Grande foi adicionada aos trajetos da Pex Tour como opção de passeio na Península de Maraú. Consulte disponibilidade, valores e detalhes do roteiro pelo WhatsApp.</p>
          </details>
          <details class="reveal">
            <summary>Como faço para reservar?</summary>
            <p>Use o formulário desta página ou clique no botão de WhatsApp para falar diretamente com a Pex Tour.</p>
          </details>
        </div>
      </div>
    </section>

    <section>
      <div class="container">
        <div class="cta-band reveal">
          <h2>Pronto para conhecer Salvador e a Bahia com outro olhar?</h2>
          <p>
            Fale agora com a Pex Tour, escolha seu passeio e receba atendimento para planejar uma experiência leve, segura e marcante.
          </p>
          <a class="btn btn-primary" href="https://wa.me/<?php echo $whatsapp; ?>?text=Ol%C3%A1%2C%20Pex%20Tour%21%20Quero%20saber%20valores%20e%20disponibilidade%20dos%20passeios." target="_blank" rel="noopener">💬 Falar com a Pex Tour</a>

          <div class="contact-grid">
            <div class="contact-card">
              <b>Guia credenciado</b>
              <span>Jameson Martins</span>
            </div>
            <a class="contact-card" href="tel:+5571992563716">
              <b>Telefone / WhatsApp</b>
              <span>(71) 99256-3716</span>
            </a>
            <a class="contact-card" href="mailto:<?php echo $email; ?>">
              <b>E-mail</b>
              <span><?php echo $email; ?></span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <a class="whatsapp-float" href="https://wa.me/<?php echo $whatsapp; ?>?text=Ol%C3%A1%2C%20Pex%20Tour%21%20Quero%20reservar%20um%20passeio." target="_blank" rel="noopener">💬 Reservar passeio</a>

  <footer>
    <div class="container">
      <strong>Pex Tour — Diversão e Cultura</strong><br>
      Passeios turísticos em Salvador e Bahia • Guia credenciado Jameson Martins
    </div>
  </footer>

  <script>
    const nav = document.getElementById('nav');
    const toggleMenu = document.getElementById('toggleMenu');
    const menuLinks = document.querySelectorAll('.menu a');

    toggleMenu?.addEventListener('click', () => {
      nav.classList.toggle('open');
      toggleMenu.textContent = nav.classList.contains('open') ? '✕ Fechar' : '☰ Menu';
    });

    menuLinks.forEach(link => {
      link.addEventListener('click', () => {
        nav.classList.remove('open');
        toggleMenu.textContent = '☰ Menu';
      });
    });

    const reveals = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('show');
      });
    }, { threshold: .12 });

    reveals.forEach(el => observer.observe(el));

    const bookingForm = document.getElementById('bookingForm');
    bookingForm?.addEventListener('submit', (event) => {
      event.preventDefault();

      const dados = Object.fromEntries(new FormData(bookingForm).entries());
      const texto = [
        'Olá, Pex Tour! Quero fazer uma reserva.',
        '',
        `Nome: ${dados.nome || '-'}`,
        `WhatsApp: ${dados.telefone || '-'}`,
        `Passeio: ${dados.passeio || '-'}`,
        `Data desejada: ${dados.data || 'A confirmar'}`,
        `Quantidade de pessoas: ${dados.pessoas || '-'}`,
        `Hotel/local de hospedagem: ${dados.hotel || 'A confirmar'}`
      ].join('\n');

      const url = `https://wa.me/<?php echo $whatsapp; ?>?text=${encodeURIComponent(texto)}`;
      window.open(url, '_blank', 'noopener');
    });
  </script>
</body>
</html>
