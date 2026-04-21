<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RecruteIA — Plateforme Intelligente de Recrutement</title>
  <meta name="description" content="RecruteIA connecte les bons profils aux bonnes opportunités grâce à l'intelligence artificielle. Matching sémantique, scoring objectif, suivi en temps réel." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link href="/css/recruteia.css?v=<?= time() ?>" rel="stylesheet">
  <link href="/css/motion.css?v=<?= time() ?>" rel="stylesheet">
  <link href="/css/cinematic.css?v=<?= time() ?>" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <style>
  /* ═══════════════════════════════════════
     PARKOUR CHARACTER — scroll-driven
  ═══════════════════════════════════════ */
  #parkour-character {
    position: fixed;
    right: 28px;
    bottom: 80px;
    width: 80px;
    height: 140px;
    z-index: 9000;
    pointer-events: none;
    transition: transform 0.2s ease, bottom 0.6s cubic-bezier(.4,0,.2,1);
    filter: drop-shadow(0 4px 16px rgba(16,55,123,0.25));
  }
  #parkour-character svg { width: 100%; height: 100%; overflow: visible; }

  .char-head      { transition: transform 0.4s ease; transform-origin: 40px 20px; }
  .char-torso     { transition: transform 0.4s ease; transform-origin: 40px 45px; }
  .char-larm      { transition: transform 0.4s ease; transform-origin: 40px 38px; }
  .char-rarm      { transition: transform 0.4s ease; transform-origin: 40px 38px; }
  .char-lleg      { transition: transform 0.4s ease; transform-origin: 40px 70px; }
  .char-rleg      { transition: transform 0.4s ease; transform-origin: 40px 70px; }

  @keyframes run-lleg  { 0%,100%{transform:rotate(-30deg)} 50%{transform:rotate(30deg)} }
  @keyframes run-rleg  { 0%,100%{transform:rotate(30deg)}  50%{transform:rotate(-30deg)} }
  @keyframes run-larm  { 0%,100%{transform:rotate(25deg)}  50%{transform:rotate(-25deg)} }
  @keyframes run-rarm  { 0%,100%{transform:rotate(-25deg)} 50%{transform:rotate(25deg)} }
  @keyframes run-bob   { 0%,100%{transform:translateY(0)}  50%{transform:translateY(-4px)} }

  .pose-run .char-lleg  { animation: run-lleg  0.5s ease-in-out infinite; }
  .pose-run .char-rleg  { animation: run-rleg  0.5s ease-in-out infinite; }
  .pose-run .char-larm  { animation: run-larm  0.5s ease-in-out infinite; }
  .pose-run .char-rarm  { animation: run-rarm  0.5s ease-in-out infinite; }
  .pose-run .char-torso { animation: run-bob   0.5s ease-in-out infinite; }

  @keyframes jump-body { 0%{transform:translateY(0)} 40%{transform:translateY(-30px)} 100%{transform:translateY(0)} }
  @keyframes jump-lleg { 0%,100%{transform:rotate(0)} 40%{transform:rotate(-40deg)} }
  @keyframes jump-rleg { 0%,100%{transform:rotate(0)} 40%{transform:rotate(40deg)} }
  @keyframes jump-arms { 0%,100%{transform:rotate(0)} 40%{transform:rotate(-70deg)} }

  .pose-jump .char-head, .pose-jump .char-torso { animation: jump-body 1s ease-in-out infinite; }
  .pose-jump .char-lleg  { animation: jump-lleg 1s ease-in-out infinite; }
  .pose-jump .char-rleg  { animation: jump-rleg 1s ease-in-out infinite; }
  .pose-jump .char-larm  { animation: jump-arms 1s ease-in-out infinite; }
  .pose-jump .char-rarm  { animation: jump-arms 1s ease-in-out infinite; }

  @keyframes handstand-wobble { 0%,100%{transform:rotate(180deg) translateY(0)} 50%{transform:rotate(180deg) translateY(-6px)} }
  @keyframes hs-legs { 0%,100%{transform:rotate(-10deg)} 50%{transform:rotate(10deg)} }

  .pose-handstand { transform: scaleX(-1); }
  .pose-handstand .char-head   { animation: handstand-wobble 1.5s ease-in-out infinite; }
  .pose-handstand .char-torso  { animation: handstand-wobble 1.5s ease-in-out infinite; }
  .pose-handstand .char-lleg   { animation: hs-legs 1.5s ease-in-out infinite; transform-origin: 40px 70px; }
  .pose-handstand .char-rleg   { animation: hs-legs 1.5s ease-in-out infinite reverse; transform-origin: 40px 70px; }
  .pose-handstand .char-larm   { transform: rotate(-160deg); }
  .pose-handstand .char-rarm   { transform: rotate(160deg); }

  @keyframes wave-arm  { 0%,100%{transform:rotate(-60deg)} 50%{transform:rotate(-130deg)} }
  @keyframes cheer-bob { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
  @keyframes cheer-lleg{ 0%,100%{transform:rotate(-5deg)} 50%{transform:rotate(5deg)} }

  .pose-wave .char-rarm  { animation: wave-arm 0.6s ease-in-out infinite; }
  .pose-wave .char-larm  { transform: rotate(30deg); }
  .pose-wave .char-torso { animation: cheer-bob 0.6s ease-in-out infinite; }
  .pose-wave .char-lleg  { animation: cheer-lleg 0.6s ease-in-out infinite; }
  .pose-wave .char-rleg  { animation: cheer-lleg 0.6s ease-in-out infinite reverse; }

  .pose-slide .char-torso { transform: rotate(-20deg) translateY(8px); }
  .pose-slide .char-head  { transform: rotate(-10deg) translateX(8px); }
  .pose-slide .char-lleg  { transform: rotate(50deg); }
  .pose-slide .char-rleg  { transform: rotate(20deg); }
  .pose-slide .char-larm  { transform: rotate(-60deg); }
  .pose-slide .char-rarm  { transform: rotate(80deg); }

  @keyframes climb-larm  { 0%,100%{transform:rotate(-70deg)} 50%{transform:rotate(-20deg)} }
  @keyframes climb-rarm  { 0%,100%{transform:rotate(-20deg)} 50%{transform:rotate(-70deg)} }
  @keyframes climb-lleg  { 0%,100%{transform:rotate(20deg)}  50%{transform:rotate(0)} }
  @keyframes climb-rleg  { 0%,100%{transform:rotate(0)}       50%{transform:rotate(20deg)} }

  .pose-climb .char-larm  { animation: climb-larm 0.6s ease-in-out infinite; }
  .pose-climb .char-rarm  { animation: climb-rarm 0.6s ease-in-out infinite; }
  .pose-climb .char-lleg  { animation: climb-lleg 0.6s ease-in-out infinite; }
  .pose-climb .char-rleg  { animation: climb-rleg 0.6s ease-in-out infinite; }
  .pose-climb .char-torso { transform: rotate(-5deg); }

  @keyframes read-bob   { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-3px)} }
  @keyframes read-head  { 0%,100%{transform:rotate(-8deg)} 50%{transform:rotate(-12deg)} }

  .pose-read .char-head  { animation: read-head 2s ease-in-out infinite; }
  .pose-read .char-torso { animation: read-bob  2s ease-in-out infinite; }
  .pose-read .char-larm  { transform: rotate(-20deg); }
  .pose-read .char-rarm  { transform: rotate(20deg); }
  .pose-read .char-lleg  { transform: rotate(5deg); }
  .pose-read .char-rleg  { transform: rotate(-5deg); }

  @keyframes flip-full  { 0%{transform:rotate(0deg)} 100%{transform:rotate(360deg)} }
  .pose-flip { transform-origin: center center; animation: flip-full 1s ease-in-out infinite; }

  @keyframes dance-torso { 0%,100%{transform:rotate(-8deg) translateY(0)} 50%{transform:rotate(8deg) translateY(-5px)} }
  @keyframes dance-larm  { 0%,100%{transform:rotate(-70deg)} 50%{transform:rotate(-10deg)} }
  @keyframes dance-rarm  { 0%,100%{transform:rotate(10deg)}  50%{transform:rotate(70deg)} }
  @keyframes dance-lleg  { 0%,100%{transform:rotate(-15deg)} 50%{transform:rotate(5deg)} }
  @keyframes dance-rleg  { 0%,100%{transform:rotate(5deg)}   50%{transform:rotate(-15deg)} }

  .pose-dance .char-torso { animation: dance-torso 0.8s ease-in-out infinite; }
  .pose-dance .char-larm  { animation: dance-larm  0.8s ease-in-out infinite; }
  .pose-dance .char-rarm  { animation: dance-rarm  0.8s ease-in-out infinite; }
  .pose-dance .char-lleg  { animation: dance-lleg  0.8s ease-in-out infinite; }
  .pose-dance .char-rleg  { animation: dance-rleg  0.8s ease-in-out infinite; }

  #char-bubble {
    position: fixed;
    right: 110px;
    background: rgba(37,99,235,0.92);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 11px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 12px 12px 0 12px;
    max-width: 140px;
    line-height: 1.4;
    pointer-events: none;
    z-index: 9001;
    opacity: 0;
    transform: scale(0.8);
    transition: opacity 0.4s ease, transform 0.4s ease, bottom 0.6s ease;
    white-space: nowrap;
  }
  #char-bubble.visible { opacity: 1; transform: scale(1); }
  #char-bubble::after {
    content: '';
    position: absolute;
    right: -8px;
    bottom: 0;
    border: 8px solid transparent;
    border-left-color: rgba(37,99,235,0.92);
    border-right: 0;
    border-bottom: 0;
  }
  </style>
</head>
<body>

<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $flashClass = isset($flash['type']) ? 'alert-' . $flash['type'] : 'alert-info';
    echo '<div class="alert-recruteia ' . htmlspecialchars($flashClass) . '" style="position:fixed;top:68px;left:0;right:0;z-index:99;margin:0;border-radius:0;text-align:center;">' . htmlspecialchars($flash['message'] ?? '') . '</div>';
}
?>

  <!-- ═══════════════════════════════════════════════
       CINEMATIC INTRO — Scroll-Driven Storytelling
       ═══════════════════════════════════════════════ -->
  <div id="cinematic-intro">
    <!-- Progress bar -->
    <div class="ci-progress"><div class="ci-progress-fill" id="ci-progress-fill"></div></div>

    <!-- Skip button -->
    <button class="ci-skip" id="ci-skip" aria-label="Passer l'intro">
      <span>Passer</span>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 4l10 8-10 8V4z"/><line x1="19" y1="5" x2="19" y2="19"/></svg>
    </button>

    <!-- Scroll hint -->
    <div class="ci-scroll-cue" id="ci-scroll-cue">
      <div class="ci-mouse">
        <div class="ci-mouse-wheel"></div>
      </div>
      <span>Scrollez pour découvrir</span>
    </div>

    <!-- SCENE 1 — Logo Reveal -->
    <div class="ci-scene" data-scene="1">
      <div class="ci-scene-content">
        <div class="ci-particles" id="ci-particles-1"></div>
        <div class="ci-logo-reveal">
          <div class="ci-logo-line ci-line-1">Recrute</div>
          <div class="ci-logo-line ci-line-2"><em>IA</em></div>
        </div>
        <div class="ci-tagline">Plateforme Intelligente de Recrutement</div>
      </div>
    </div>

    <!-- SCENE 2 — The Problem -->
    <div class="ci-scene" data-scene="2">
      <div class="ci-scene-content">
        <div class="ci-chapter">ACTE I</div>
        <div class="ci-narration">
          <span class="ci-word">Chaque</span>
          <span class="ci-word">jour,</span>
          <span class="ci-word">des</span>
          <span class="ci-word">milliers</span>
          <span class="ci-word">de</span>
          <span class="ci-word">talents</span>
          <span class="ci-word ci-highlight">passent</span>
          <span class="ci-word ci-highlight">inaperçus.</span>
        </div>
        <div class="ci-sub-narration">Noyés dans des piles de CV. Ignorés par des processus obsolètes.</div>
      </div>
    </div>

    <!-- SCENE 3 — Chaos Visualization -->
    <div class="ci-scene" data-scene="3">
      <div class="ci-scene-content">
        <div class="ci-chaos-container">
          <div class="ci-paper ci-p1">📄</div>
          <div class="ci-paper ci-p2">📄</div>
          <div class="ci-paper ci-p3">📋</div>
          <div class="ci-paper ci-p4">📄</div>
          <div class="ci-paper ci-p5">📝</div>
          <div class="ci-paper ci-p6">📄</div>
          <div class="ci-paper ci-p7">📋</div>
          <div class="ci-paper ci-p8">📄</div>
        </div>
        <div class="ci-narration ci-chaos-text">
          <span class="ci-word">Tri</span>
          <span class="ci-word">manuel.</span>
          <span class="ci-word">Biais</span>
          <span class="ci-word">humains.</span>
          <span class="ci-word ci-strike">Lenteur.</span>
          <span class="ci-word ci-strike">Opacité.</span>
        </div>
        <div class="ci-stat-reveal">
          <div class="ci-stat-item">
            <div class="ci-stat-big">72%</div>
            <div class="ci-stat-label">des recruteurs submergés</div>
          </div>
          <div class="ci-stat-item">
            <div class="ci-stat-big">45s</div>
            <div class="ci-stat-label">temps moyen par CV</div>
          </div>
        </div>
      </div>
    </div>

    <!-- SCENE 4 — The Turning Point -->
    <div class="ci-scene" data-scene="4">
      <div class="ci-scene-content">
        <div class="ci-chapter">ACTE II</div>
        <div class="ci-turning-point">
          <div class="ci-tp-line ci-tp-1">Et si</div>
          <div class="ci-tp-line ci-tp-2">l'intelligence artificielle</div>
          <div class="ci-tp-line ci-tp-3">changeait <em>tout</em> ?</div>
        </div>
        <div class="ci-pulse-ring"></div>
        <div class="ci-pulse-ring ci-ring-2"></div>
        <div class="ci-pulse-ring ci-ring-3"></div>
      </div>
    </div>

    <!-- SCENE 5 — The Solution -->
    <div class="ci-scene" data-scene="5">
      <div class="ci-scene-content">
        <div class="ci-solution-grid">
          <div class="ci-sol-card ci-sol-1">
            <div class="ci-sol-icon">🧠</div>
            <div class="ci-sol-title">Analyse Sémantique</div>
            <div class="ci-sol-bar"><div class="ci-sol-fill"></div></div>
          </div>
          <div class="ci-sol-card ci-sol-2">
            <div class="ci-sol-icon">⚡</div>
            <div class="ci-sol-title">Matching Instantané</div>
            <div class="ci-sol-bar"><div class="ci-sol-fill"></div></div>
          </div>
          <div class="ci-sol-card ci-sol-3">
            <div class="ci-sol-icon">🎯</div>
            <div class="ci-sol-title">Scoring Objectif</div>
            <div class="ci-sol-bar"><div class="ci-sol-fill"></div></div>
          </div>
        </div>
        <div class="ci-narration" style="margin-top:40px;">
          <span class="ci-word">Précision.</span>
          <span class="ci-word">Rapidité.</span>
          <span class="ci-word ci-highlight">Équité.</span>
        </div>
      </div>
    </div>

    <!-- SCENE 6 — The Reveal / Transition -->
    <div class="ci-scene" data-scene="6">
      <div class="ci-scene-content">
        <div class="ci-chapter" style="color:rgba(147,197,253,0.6);">ACTE III</div>
        <div class="ci-final-reveal">
          <div class="ci-fr-line">Le recrutement</div>
          <div class="ci-fr-line ci-fr-em"><em>intelligent</em></div>
          <div class="ci-fr-line">commence maintenant.</div>
        </div>
        <div class="ci-enter-btn" id="ci-enter">
          <span>Entrer</span>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17l9.2-5L7 7V17z"/></svg>
        </div>
      </div>
    </div>
  </div>

  <!-- ─── NAV ─── -->
  <nav class="topnav" id="navbar">
    <a href="/" class="logo">Recrute <em style="color:var(--green);">IA</em></a>

    <div class="nav-links">
      <a href="#features">Fonctionnalités</a>
      <a href="#compare">Pourquoi nous ?</a>
      <a href="#roles">Parcours</a>
    </div>

    <div class="nav-right">
      <?php if (!empty($loggedIn) && !empty($dashboardUrl)) { ?>
        <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="btn btn-gold"><?= htmlspecialchars($dashboardLabel) ?></a>
        <a href="/logout" class="btn btn-ghost">Déconnexion</a>
      <?php } else { ?>
        <a href="/login" class="btn btn-ghost" style="border-width: 1px;">Connexion</a>
        <a href="/register" class="btn btn-green">S'inscrire</a>
      <?php } ?>
    </div>
  </nav>

  <!-- ─── HERO ─── -->
  <section id="hero">
    <canvas id="three-canvas"></canvas>
    <div class="hero-glow-1"></div>
    <div class="hero-glow-2"></div>

    <div class="hero-inner">
      <div class="hero-eyebrow" data-reveal="scale" data-delay="1">Recrutement augmenté par l'IA</div>

      <h1 class="hero-title" data-reveal="up" data-delay="2">
        Le recrutement<br><em>intelligent</em> commence ici
      </h1>

      <p class="hero-subtitle" data-reveal="up" data-delay="3">
        Analyse de CV, matching sémantique, scoring objectif. RecruteIA connecte les bons profils aux bonnes opportunités — rapidement, équitablement, transparemment.
      </p>

      <div class="hero-cta" data-reveal="up" data-delay="4">
        <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=candidate' ?>" class="cta-card candidate" data-magnetic>
          <div class="cta-card-icon">🎓</div>
          <h3>Je suis candidat</h3>
          <p>Postulez aux offres et suivez vos candidatures en temps réel</p>
          <span class="cta-arrow">↗</span>
        </a>
        <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=recruiter' ?>" class="cta-card recruiter" data-magnetic>
          <div class="cta-card-icon">💼</div>
          <h3>Je suis recruteur</h3>
          <p>Gérez vos offres et trouvez les meilleurs profils par l'IA</p>
          <span class="cta-arrow">↗</span>
        </a>
      </div>
    </div>

    <div class="scroll-hint">
      <div class="scroll-line"></div>
      <span>Découvrir</span>
    </div>
  </section>

  <!-- ─── STATS ─── -->
  <div class="stats-strip">
    <div class="stat-item" data-reveal="up" data-delay="1">
      <div class="stat-num"><em data-count="98">0</em>%</div>
      <div class="stat-label">Précision du matching IA</div>
    </div>
    <div class="stat-item" data-reveal="up" data-delay="2">
      <div class="stat-num" data-count-text="3×">3×</div>
      <div class="stat-label">Plus rapide qu'un tri manuel</div>
    </div>
    <div class="stat-item" data-reveal="up" data-delay="3">
      <div class="stat-num"><em data-count="500">0</em>+</div>
      <div class="stat-label">Entreprises utilisatrices</div>
    </div>
    <div class="stat-item" data-reveal="up" data-delay="4">
      <div class="stat-num" data-count-text="24h">24h</div>
      <div class="stat-label">Délai moyen de réponse</div>
    </div>
  </div>

  <!-- ─── FEATURES ─── -->
  <section id="features">
    <div class="section-label" data-reveal="fade">Fonctionnalités</div>
    <h2 class="section-title" data-reveal="up">Une technologie au<br>service <em>de l'humain</em></h2>
    <p class="section-sub" data-reveal="up" data-delay="1">Nous ne remplaçons pas le recruteur — nous lui donnons des super-pouvoirs. Chaque outil est conçu pour rendre le processus plus juste et plus efficace.</p>

    <div class="features-grid">
      <div class="feature-card visible" data-reveal="up" data-delay="1">
        <div class="feat-icon gold">🧠</div>
        <h4>IA de matching sémantique</h4>
        <p>Notre moteur analyse en profondeur le contenu des CV pour calculer un score de correspondance objectif par rapport à chaque offre d'emploi.</p>
      </div>
      <div class="feature-card visible" data-reveal="up" data-delay="2">
        <div class="feat-icon green">📄</div>
        <h4>Génération de CV automatique</h4>
        <p>À partir du profil candidat, RecruteIA génère automatiquement un CV professionnel au format PDF, prêt à l'emploi.</p>
      </div>
      <div class="feature-card visible" data-reveal="up" data-delay="3">
        <div class="feat-icon blue">📊</div>
        <h4>Suivi transparent en temps réel</h4>
        <p>Candidats et recruteurs suivent l'avancement des dossiers avec un tableau de bord clair et des notifications instantanées.</p>
      </div>
      <div class="feature-card visible" data-reveal="up" data-delay="4">
        <div class="feat-icon gold">⚡</div>
        <h4>Shortlist pré-triée</h4>
        <p>Fini les centaines de CV à éplucher. RecruteIA présente une shortlist ordonnée par pertinence, avec des justifications détaillées.</p>
      </div>
      <div class="feature-card visible" data-reveal="up" data-delay="5">
        <div class="feat-icon green">🎯</div>
        <h4>Recommandations candidats</h4>
        <p>Le système identifie les points faibles du profil et suggère des améliorations concrètes pour maximiser les chances d'embauche.</p>
      </div>
      <div class="feature-card visible" data-reveal="up" data-delay="6">
        <div class="feat-icon blue">🔒</div>
        <h4>Processus objectif et équitable</h4>
        <p>Critères de sélection standardisés, biais réduits, et traçabilité complète des décisions pour un recrutement plus juste.</p>
      </div>
    </div>
  </section>

  <!-- ─── COMPARE ─── -->
  <div class="compare-section" id="compare">
    <div class="compare-inner">
      <div class="section-label" data-reveal="fade">Pourquoi changer ?</div>
      <h2 class="section-title" data-reveal="up">Ancienne méthode vs<br><em>RecruteIA</em></h2>
      <p class="section-sub" data-reveal="up" data-delay="1">Chaque minute passée à trier manuellement des CV est une minute de moins consacrée à vos candidats. Il est temps de changer d'approche.</p>

      <div class="compare-grid">
        <div class="compare-card old" data-reveal="left" data-delay="1">
          <span class="compare-badge old">⚠ Méthode traditionnelle</span>
          <h3>Le recrutement tel qu'il était</h3>
          <ul class="compare-list">
            <li><span class="li-icon cross">✕</span>Tri manuel de centaines de CV chronophage</li>
            <li><span class="li-icon cross">✕</span>Critères subjectifs et biais involontaires</li>
            <li><span class="li-icon cross">✕</span>Délais longs pour les candidats sans retour</li>
            <li><span class="li-icon cross">✕</span>Aucune visibilité sur l'avancement du dossier</li>
            <li><span class="li-icon cross">✕</span>Risque de passer à côté des meilleurs profils</li>
            <li><span class="li-icon cross">✕</span>Processus non documenté, difficile à auditer</li>
          </ul>
        </div>

        <div class="compare-card new" data-reveal="right" data-delay="2">
          <span class="compare-badge new">✦ RecruteIA</span>
          <h3>Le recrutement de demain, aujourd'hui</h3>
          <ul class="compare-list">
            <li><span class="li-icon check">✓</span>Analyse automatique des CV par intelligence artificielle</li>
            <li><span class="li-icon check">✓</span>Score de correspondance objectif et standardisé</li>
            <li><span class="li-icon check">✓</span>Shortlist pré-triée prête en quelques secondes</li>
            <li><span class="li-icon check">✓</span>Suivi en temps réel pour chaque candidat</li>
            <li><span class="li-icon check">✓</span>Recommandations personnalisées pour améliorer les profils</li>
            <li><span class="li-icon check">✓</span>Historique complet et traçabilité totale</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- ─── PROCESS ─── -->
  <section id="process">
    <div class="section-label" data-reveal="fade">Comment ça marche ?</div>
    <h2 class="section-title" data-reveal="up">Un processus <em>en 4 étapes</em></h2>
    <p class="section-sub" data-reveal="up" data-delay="1">De l'inscription à la sélection finale, chaque étape est conçue pour être simple, rapide et transparente pour toutes les parties.</p>

    <div class="process-grid">
      <div class="process-step visible" data-reveal="up" data-delay="1">
        <div class="step-num">01</div>
        <h4>Inscription & profil</h4>
        <p>Créez votre compte candidat ou recruteur en quelques minutes et complétez votre profil.</p>
      </div>
      <div class="process-step visible" data-reveal="up" data-delay="2">
        <div class="step-num">02</div>
        <h4>Analyse IA du CV</h4>
        <p>Notre moteur extrait et normalise automatiquement toutes les informations de votre CV.</p>
      </div>
      <div class="process-step visible" data-reveal="up" data-delay="3">
        <div class="step-num">03</div>
        <h4>Matching intelligent</h4>
        <p>Les profils sont scorés et classés automatiquement par rapport à chaque offre disponible.</p>
      </div>
      <div class="process-step visible" data-reveal="up" data-delay="4">
        <div class="step-num">04</div>
        <h4>Sélection & retour</h4>
        <p>Le recruteur finalise sa sélection, le candidat reçoit un retour clair et actionnable.</p>
      </div>
    </div>
  </section>

  <!-- ─── ROLES ─── -->
  <div class="roles-section" id="roles">
    <div class="roles-inner">
      <div class="section-label" data-reveal="fade">Parcours utilisateur</div>
      <h2 class="section-title" data-reveal="up">Une plateforme, <em>trois rôles</em></h2>
      <p class="section-sub" data-reveal="up" data-delay="1">Chaque utilisateur dispose d'un espace adapté à ses besoins avec les outils qui lui correspondent.</p>

      <div class="roles-grid">
        <div class="role-card candidate" data-reveal="up" data-delay="1">
          <div class="role-icon">🎓</div>
          <h3>Candidat</h3>
          <span class="role-tag">Espace personnel</span>
          <p>Postulez aux offres qui correspondent à votre profil et suivez l'avancement de vos candidatures avec une transparence totale.</p>
          <ul class="role-features">
            <li><span class="rf-dot"></span>Création et gestion de profil complet</li>
            <li><span class="rf-dot"></span>Import et analyse automatique du CV</li>
            <li><span class="rf-dot"></span>Candidature en un clic aux offres</li>
            <li><span class="rf-dot"></span>Suivi en temps réel des dossiers</li>
            <li><span class="rf-dot"></span>Recommandations d'amélioration IA</li>
            <li><span class="rf-dot"></span>Génération PDF du CV professionnel</li>
          </ul>
          <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=candidate' ?>" class="btn btn-green" style="width:100%; justify-content:center;">Créer mon profil candidat →</a>
        </div>

        <div class="role-card recruiter" data-reveal="up" data-delay="2">
          <div class="role-icon">💼</div>
          <h3>Recruteur</h3>
          <span class="role-tag">Espace entreprise</span>
          <p>Publiez vos offres et laissez l'IA trier et classer les candidatures pour vous présenter les meilleurs profils en priorité.</p>
          <ul class="role-features">
            <li><span class="rf-dot"></span>Publication et gestion des offres</li>
            <li><span class="rf-dot"></span>Shortlist triée par score IA</li>
            <li><span class="rf-dot"></span>Vue détaillée des profils candidats</li>
            <li><span class="rf-dot"></span>Pipeline de sélection personnalisable</li>
            <li><span class="rf-dot"></span>Statistiques de recrutement en temps réel</li>
            <li><span class="rf-dot"></span>Export des données et rapports</li>
          </ul>
          <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=recruiter' ?>" class="btn btn-gold" style="width:100%; justify-content:center;">Accéder à l'espace recruteur →</a>
        </div>

        <div class="role-card admin" data-reveal="up" data-delay="3">
          <div class="role-icon">⚙️</div>
          <h3>Administrateur</h3>
          <span class="role-tag">Supervision globale</span>
          <p>Supervisez l'ensemble de la plateforme, gérez les utilisateurs et accédez aux statistiques globales d'utilisation.</p>
          <ul class="role-features">
            <li><span class="rf-dot"></span>Gestion complète des utilisateurs</li>
            <li><span class="rf-dot"></span>Dashboard de statistiques globales</li>
            <li><span class="rf-dot"></span>Import CSV de candidats en masse</li>
            <li><span class="rf-dot"></span>Configuration du pipeline IA</li>
            <li><span class="rf-dot"></span>Logs d'activité et audit trail</li>
            <li><span class="rf-dot"></span>Export et reporting avancé</li>
          </ul>
          <a href="/login" class="btn btn-ghost" style="width:100%; justify-content:center; border-color:rgba(37,99,235,0.2); color:#2563eb">Connexion admin →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- ─── CTA ─── -->
  <div class="cta-section">
    <div class="cta-bg-glow"></div>
    <div class="cta-inner">
      <div class="section-label" data-reveal="fade">Prêt à commencer ?</div>
      <h2 class="section-title" data-reveal="up">Transformez votre<br>recrutement <em>dès aujourd'hui</em></h2>
      <p data-reveal="up" data-delay="1">Rejoignez les entreprises qui font confiance à RecruteIA pour trouver les meilleurs talents, plus vite, avec plus de justesse.</p>
      <div class="cta-buttons" data-reveal="scale" data-delay="2">
        <?php if (!empty($loggedIn) && !empty($dashboardUrl)) { ?>
          <a href="<?= htmlspecialchars($dashboardUrl) ?>" class="btn btn-green" style="padding: 13px 32px; font-size:14px;"><?= htmlspecialchars($dashboardLabel) ?></a>
        <?php } else { ?>
          <a href="/register" class="btn btn-green" style="padding: 13px 32px; font-size:14px;">Créer un compte gratuit</a>
        <?php } ?>
      </div>
    </div>
  </div>

  <!-- ─── PARKOUR CHARACTER ─── -->
  <div id="parkour-character" class="pose-run">
    <svg viewBox="0 0 80 140" fill="none" xmlns="http://www.w3.org/2000/svg">
      <g class="char-head">
        <circle cx="40" cy="16" r="11" fill="#2563eb" stroke="#1d4ed8" stroke-width="2"/>
        <circle cx="36" cy="15" r="2" fill="#fff"/>
        <circle cx="44" cy="15" r="2" fill="#fff"/>
        <circle cx="37" cy="15" r="1" fill="#1e3a8a"/>
        <circle cx="45" cy="15" r="1" fill="#1e3a8a"/>
        <path d="M36 20 Q40 24 44 20" stroke="#fff" stroke-width="1.5" stroke-linecap="round" fill="none"/>
      </g>
      <g class="char-torso">
        <rect x="32" y="28" width="16" height="28" rx="5" fill="#1d4ed8"/>
        <rect x="35" y="32" width="10" height="4" rx="2" fill="#3b82f6" opacity="0.6"/>
      </g>
      <g class="char-larm">
        <rect x="20" y="30" width="12" height="4" rx="2" fill="#3b82f6" transform="rotate(15 26 32)"/>
        <circle cx="20" cy="34" r="3" fill="#60a5fa"/>
      </g>
      <g class="char-rarm">
        <rect x="48" y="30" width="12" height="4" rx="2" fill="#3b82f6" transform="rotate(-15 54 32)"/>
        <circle cx="60" cy="34" r="3" fill="#60a5fa"/>
      </g>
      <g class="char-lleg">
        <rect x="33" y="56" width="8" height="26" rx="4" fill="#1e3a8a"/>
        <rect x="30" y="78" width="14" height="6" rx="3" fill="#93c5fd"/>
      </g>
      <g class="char-rleg">
        <rect x="39" y="56" width="8" height="26" rx="4" fill="#1e3a8a"/>
        <rect x="36" y="78" width="14" height="6" rx="3" fill="#93c5fd"/>
      </g>
    </svg>
  </div>
  <div id="char-bubble">Let's go! 🚀</div>

  <!-- ─── FOOTER ─── -->
  <footer>
    <a href="/" class="footer-logo">Recrute<em>IA</em></a>
    <div class="footer-links">
      <a href="#features">Fonctionnalités</a>
      <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=candidate' ?>">Candidats</a>
      <a href="<?= !empty($loggedIn) ? htmlspecialchars($dashboardUrl ?? '/register') : '/register?role=recruiter' ?>">Recruteurs</a>
      <a href="/login">Connexion</a>
      <a href="/register">Inscription</a>
    </div>
    <div class="footer-right">Plateforme intelligente de recrutement &copy; 2025</div>
  </footer>

  <script>
  /* ═══════════════════════════════════════════════════
     MOTION ENGINE — Senior-Level JS
     Scroll Reveals · Animated Counters · Parallax
     Magnetic Hover · Three.js Particles
     ═══════════════════════════════════════════════════ */

  (function motion() {
    'use strict';

    /* ─── 1. SCROLL REVEAL SYSTEM ─── */
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('[data-reveal]').forEach(el => {
      revealObserver.observe(el);
    });

    /* ─── 2. ANIMATED COUNTERS ─── */
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.count);
          if (isNaN(target)) return;
          animateCounter(el, 0, target, 1800);
          counterObserver.unobserve(el);
        }
      });
    }, { threshold: 0.3 });

    document.querySelectorAll('[data-count]').forEach(el => {
      counterObserver.observe(el);
    });

    function animateCounter(el, start, end, duration) {
      const startTime = performance.now();
      function tick(now) {
        const elapsed = now - startTime;
        const progress = Math.min(elapsed / duration, 1);
        // Ease out expo
        const eased = 1 - Math.pow(1 - progress, 4);
        const current = Math.round(start + (end - start) * eased);
        el.textContent = current;
        if (progress < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    }

    /* ─── 3. MAGNETIC HOVER EFFECT ─── */
    document.querySelectorAll('[data-magnetic]').forEach(el => {
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const x = e.clientX - rect.left - rect.width / 2;
        const y = e.clientY - rect.top - rect.height / 2;
        el.style.transform = `translateY(-8px) translate(${x * 0.08}px, ${y * 0.08}px)`;
      });
      el.addEventListener('mouseleave', () => {
        el.style.transform = '';
      });
    });

    /* ─── 4. SMOOTH PARALLAX ─── */
    let ticking = false;
    const heroGlow1 = document.querySelector('.hero-glow-1');
    const heroGlow2 = document.querySelector('.hero-glow-2');
    const heroTitle = document.querySelector('#hero .hero-title');
    const heroSub   = document.querySelector('#hero .hero-subtitle');

    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          const sy = window.scrollY;
          if (heroGlow1) heroGlow1.style.transform = `translate(${sy * 0.03}px, ${sy * 0.05}px)`;
          if (heroGlow2) heroGlow2.style.transform = `translate(${-sy * 0.02}px, ${-sy * 0.04}px)`;
          if (heroTitle && sy < 800) heroTitle.style.transform = `translateY(${sy * 0.15}px)`;
          if (heroSub && sy < 800)   heroSub.style.transform   = `translateY(${sy * 0.1}px)`;
          ticking = false;
        });
        ticking = true;
      }
    }, { passive: true });

    /* ─── 5. NAVBAR SCROLL ─── */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    /* ─── 6. SMOOTH SCROLL for anchor links ─── */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });

  })();

  /* ─── PARKOUR CHARACTER CONTROLLER ─── */
  (function() {
    const char    = document.getElementById('parkour-character');
    const bubble  = document.getElementById('char-bubble');
    let   bubbleTimeout = null;

    const zones = [
      { from: 0,    to: 300,  pose:'pose-run',       bottom: 80,  flip:false,  msg: "Let's go! 🚀" },
      { from: 300,  to: 600,  pose:'pose-jump',      bottom: 180, flip:false,  msg: "Leaping ahead! ✨" },
      { from: 600,  to: 900,  pose:'pose-handstand', bottom: 80,  flip:false,  msg: "Look, no hands! 🤸" },
      { from: 900,  to: 1200, pose:'pose-slide',     bottom: 60,  flip:true,   msg: "Sliding in! 💨" },
      { from: 1200, to: 1600, pose:'pose-climb',     bottom: 160, flip:false,  msg: "Climbing up! 🧗" },
      { from: 1600, to: 2000, pose:'pose-wave',      bottom: 80,  flip:true,   msg: "Bonjour! 👋" },
      { from: 2000, to: 2400, pose:'pose-dance',     bottom: 80,  flip:false,  msg: "Yeeah! 🕺" },
      { from: 2400, to: 2800, pose:'pose-flip',      bottom: 100, flip:false,  msg: "360! 🌀" },
      { from: 2800, to: 9e9,  pose:'pose-run',       bottom: 80,  flip:true,   msg: "Heading home! 🏁" },
    ];

    const ALL_POSES = ['pose-run','pose-jump','pose-handstand','pose-slide',
                       'pose-climb','pose-wave','pose-dance','pose-flip','pose-read'];

    let currentZoneIdx = -1;

    function showBubble(msg, bottomPx) {
      clearTimeout(bubbleTimeout);
      bubble.textContent = msg;
      bubble.style.bottom = (bottomPx + 50) + 'px';
      bubble.classList.add('visible');
      bubbleTimeout = setTimeout(() => bubble.classList.remove('visible'), 2200);
    }

    function applyZone(zone, idx) {
      if (idx === currentZoneIdx) return;
      currentZoneIdx = idx;
      char.classList.remove(...ALL_POSES);
      char.classList.add(zone.pose);
      char.style.transform = zone.flip ? 'scaleX(-1)' : 'scaleX(1)';
      char.style.bottom = zone.bottom + 'px';
      showBubble(zone.msg, zone.bottom);
    }

    function onScroll() {
      const sy = window.scrollY;
      for (let i = 0; i < zones.length; i++) {
        if (sy >= zones[i].from && sy < zones[i].to) {
          applyZone(zones[i], i);
          break;
        }
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    document.querySelectorAll('.feature-card, .role-card, .process-step, .compare-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        char.classList.remove(...ALL_POSES);
        char.classList.add('pose-wave');
        showBubble('Regardez ça! 👀', parseInt(char.style.bottom) || 80);
        setTimeout(() => {
          char.classList.remove(...ALL_POSES);
          char.classList.add(zones[currentZoneIdx]?.pose || 'pose-run');
        }, 1800);
      });
    });
  })();

  /* ─── THREE.JS — PREMIUM PARTICLE NETWORK ─── */
  (function() {
    const canvas = document.getElementById('three-canvas');
    if (!canvas || typeof THREE === 'undefined') return;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(70, window.innerWidth / window.innerHeight, 1, 3000);
    camera.position.z = 1200;

    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    const COUNT = 140;
    const geo = new THREE.BufferGeometry();
    const pos = new Float32Array(COUNT * 3);
    const col = new Float32Array(COUNT * 3);
    const sizes = new Float32Array(COUNT);

    // Blue-themed color palette
    const blue1 = new THREE.Color(0x3b82f6);
    const blue2 = new THREE.Color(0x60a5fa);
    const blue3 = new THREE.Color(0x93c5fd);
    const purple = new THREE.Color(0xa78bfa);
    const cyan  = new THREE.Color(0x22d3ee);

    const particles = [];
    for (let i = 0; i < COUNT; i++) {
      const x = (Math.random() - 0.5) * 2600;
      const y = (Math.random() - 0.5) * 2600;
      const z = (Math.random() - 0.5) * 1400;
      pos[i*3] = x; pos[i*3+1] = y; pos[i*3+2] = z;
      const r = Math.random();
      const c = r < 0.3 ? blue1 : r < 0.5 ? blue2 : r < 0.7 ? blue3 : r < 0.85 ? purple : cyan;
      col[i*3] = c.r * (0.6 + Math.random()*0.4);
      col[i*3+1] = c.g * (0.6 + Math.random()*0.4);
      col[i*3+2] = c.b * (0.6 + Math.random()*0.4);
      sizes[i] = 1.5 + Math.random() * 2;
      particles.push({ x, y, z,
        vx: (Math.random()-0.5)*0.25,
        vy: (Math.random()-0.5)*0.25,
        vz: (Math.random()-0.5)*0.12
      });
    }

    geo.setAttribute('position', new THREE.BufferAttribute(pos, 3));
    geo.setAttribute('color', new THREE.BufferAttribute(col, 3));

    const mat = new THREE.PointsMaterial({
      size: 2.5, vertexColors: true,
      transparent: true, opacity: 0.75,
      blending: THREE.AdditiveBlending, depthWrite: false
    });

    const points = new THREE.Points(geo, mat);
    scene.add(points);

    // Connection lines
    const lineGeo = new THREE.BufferGeometry();
    const linePts = [];
    const MAX_DIST = 280;

    const lineMatMesh = new THREE.LineBasicMaterial({
      color: 0x3b82f6, transparent: true, opacity: 0.08,
      blending: THREE.AdditiveBlending
    });
    const lineSegments = new THREE.LineSegments(lineGeo, lineMatMesh);
    scene.add(lineSegments);

    let mouseX = 0, mouseY = 0;
    document.addEventListener('mousemove', e => {
      mouseX = (e.clientX / window.innerWidth - 0.5) * 60;
      mouseY = (e.clientY / window.innerHeight - 0.5) * 60;
    });

    window.addEventListener('resize', () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    const clock = new THREE.Clock();
    function animate() {
      requestAnimationFrame(animate);
      const t = clock.getElapsedTime();

      // Smooth camera follow
      camera.position.x += (mouseX - camera.position.x) * 0.02;
      camera.position.y += (-mouseY - camera.position.y) * 0.02;
      camera.lookAt(scene.position);

      const positions = geo.attributes.position.array;
      for (let i = 0; i < COUNT; i++) {
        const p = particles[i];
        p.x += p.vx;
        p.y += p.vy + Math.sin(t * 0.3 + i * 0.1) * 0.06;
        p.z += p.vz;
        if (Math.abs(p.x) > 1300) p.vx *= -1;
        if (Math.abs(p.y) > 1300) p.vy *= -1;
        if (Math.abs(p.z) > 700) p.vz *= -1;
        positions[i*3] = p.x;
        positions[i*3+1] = p.y;
        positions[i*3+2] = p.z;
      }
      geo.attributes.position.needsUpdate = true;
      points.rotation.y += 0.0006;
      points.rotation.x += 0.0002;

      // Update lines every 3 frames
      if (Math.round(t * 60) % 3 === 0) {
        linePts.length = 0;
        for (let a = 0; a < COUNT; a++) {
          for (let b = a+1; b < COUNT; b++) {
            const dx = particles[a].x - particles[b].x;
            const dy = particles[a].y - particles[b].y;
            const dz = particles[a].z - particles[b].z;
            const d2 = dx*dx + dy*dy + dz*dz;
            if (d2 < MAX_DIST*MAX_DIST) {
              linePts.push(particles[a].x, particles[a].y, particles[a].z);
              linePts.push(particles[b].x, particles[b].y, particles[b].z);
            }
          }
        }
        lineGeo.setAttribute('position', new THREE.BufferAttribute(new Float32Array(linePts), 3));
      }

      renderer.render(scene, camera);
    }
    animate();
  })();
  </script>

  <!-- ═══════════════════════════════════════════════
       CINEMATIC INTRO ENGINE — Scroll-Driven Director
       ═══════════════════════════════════════════════ -->
  <script>
  (function cinematicIntro() {
    'use strict';

    const intro   = document.getElementById('cinematic-intro');
    if (!intro) return;

    const scenes  = intro.querySelectorAll('.ci-scene');
    const progress= document.getElementById('ci-progress-fill');
    const skipBtn = document.getElementById('ci-skip');
    const enterBtn= document.getElementById('ci-enter');
    const scrollCue = document.getElementById('ci-scroll-cue');
    const navbar  = document.getElementById('navbar');
    const SCENE_COUNT = scenes.length;

    // Add active class to body
    document.body.classList.add('ci-active');

    // Floating particles for scene 1
    const particleContainer = document.getElementById('ci-particles-1');
    if (particleContainer) {
      for (let i = 0; i < 40; i++) {
        const dot = document.createElement('div');
        const size = 2 + Math.random() * 3;
        const x = Math.random() * 100;
        const y = Math.random() * 100;
        const dur = 6 + Math.random() * 10;
        const delay = Math.random() * 5;
        const colors = ['rgba(59,130,246,0.3)','rgba(96,165,250,0.25)','rgba(147,197,253,0.2)','rgba(167,139,250,0.2)'];
        Object.assign(dot.style, {
          position: 'absolute',
          width: size + 'px',
          height: size + 'px',
          borderRadius: '50%',
          background: colors[Math.floor(Math.random()*colors.length)],
          left: x + '%',
          top: y + '%',
          animation: `ciParticleFloat ${dur}s ease-in-out ${delay}s infinite alternate`,
          pointerEvents: 'none'
        });
        particleContainer.appendChild(dot);
      }
    }

    // Inject particle keyframes
    const particleStyle = document.createElement('style');
    particleStyle.textContent = `
      @keyframes ciParticleFloat {
        0%   { transform: translate(0, 0) scale(1); opacity: 0.3; }
        50%  { transform: translate(${20-Math.random()*40}px, ${-30-Math.random()*40}px) scale(1.5); opacity: 0.7; }
        100% { transform: translate(${-20+Math.random()*40}px, ${20-Math.random()*40}px) scale(0.8); opacity: 0.2; }
      }
    `;
    document.head.appendChild(particleStyle);

    // Scene controller
    let currentScene = -1;
    let dismissed = false;

    function updateScenes() {
      if (dismissed) return;

      const scrollY = window.scrollY;
      const introHeight = intro.offsetHeight;
      const viewH = window.innerHeight;
      const totalScroll = introHeight - viewH;
      const prog = Math.min(Math.max(scrollY / totalScroll, 0), 1);

      // Update progress bar
      if (progress) progress.style.width = (prog * 100) + '%';

      // Determine active scene
      const sceneIndex = Math.min(Math.floor(prog * SCENE_COUNT), SCENE_COUNT - 1);

      // Hide scroll cue after first scroll
      if (scrollCue && scrollY > 60) scrollCue.classList.add('hidden');

      if (sceneIndex !== currentScene) {
        // Deactivate previous
        scenes.forEach(s => {
          s.classList.remove('active');
          s.classList.remove('exiting');
        });

        // Mark scenes before current as exiting
        for (let i = 0; i < sceneIndex; i++) {
          scenes[i].classList.add('exiting');
        }

        // Activate current
        scenes[sceneIndex].classList.add('active');
        currentScene = sceneIndex;
      }

      // Auto-dismiss when scrolled past intro
      if (scrollY >= totalScroll - 10) {
        // Don't auto-dismiss, let user click enter
      }
    }

    // Dismiss function
    function dismissIntro() {
      if (dismissed) return;
      dismissed = true;

      // Outro animation
      intro.classList.add('outro');
      document.body.classList.remove('ci-active');

      // Hide progress & skip
      const progressBar = document.querySelector('.ci-progress');
      if (progressBar) progressBar.style.opacity = '0';
      if (skipBtn) skipBtn.style.opacity = '0';
      if (scrollCue) scrollCue.style.opacity = '0';

      // After animation, remove intro and scroll to top
      setTimeout(() => {
        intro.classList.add('dismissed');
        window.scrollTo({ top: 0, behavior: 'instant' });

        // Show nav smoothly
        if (navbar) {
          navbar.style.transition = 'opacity 0.6s ease';
          navbar.style.opacity = '1';
          navbar.style.pointerEvents = 'auto';
        }

        // Store in session so intro doesn't show again
        try { sessionStorage.setItem('ci-seen', '1'); } catch(e) {}
      }, 1200);
    }

    // Skip button
    if (skipBtn) skipBtn.addEventListener('click', dismissIntro);

    // Enter button
    if (enterBtn) enterBtn.addEventListener('click', dismissIntro);

    // Scroll listener
    window.addEventListener('scroll', updateScenes, { passive: true });

    // Initialize first scene
    requestAnimationFrame(() => {
      scenes[0].classList.add('active');
      currentScene = 0;
    });

    // Check if already seen this session
    try {
      if (sessionStorage.getItem('ci-seen') === '1') {
        dismissed = true;
        intro.classList.add('dismissed');
        document.body.classList.remove('ci-active');
        const progressBar = document.querySelector('.ci-progress');
        if (progressBar) progressBar.style.display = 'none';
        if (skipBtn) skipBtn.style.display = 'none';
        if (scrollCue) scrollCue.style.display = 'none';
        if (navbar) {
          navbar.style.opacity = '1';
          navbar.style.pointerEvents = 'auto';
        }
      }
    } catch(e) {}

  })();
  </script>

  <!-- CHATBOT INTEGRATION -->
  <?php include __DIR__ . '/components/chatbot.php'; ?>
</body>
</html>
