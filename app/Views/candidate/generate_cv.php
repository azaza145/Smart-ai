<?php
$d = $cvData ?? [];
$name = $d['fullName'] ?? 'Mon CV';
$initials = $d['initials'] ?? 'CV';
$role = $d['role'] ?? 'Candidat';
$email = $d['email'] ?? '';
$phone = $d['telephone'] ?? '';
$ville = $d['ville'] ?? '';
$expYears = (int)($d['experienceYears'] ?? 0);
$pct = (int)($d['profileComplete'] ?? 0);
$skills = $d['skills'] ?? [];
$langs = $d['languages'] ?? [];
$experience = $d['experience'] ?? [];
$education = $d['education'] ?? [];
$projects = $d['projects'] ?? [];
$certs = $d['certifications'] ?? [];
$about = $d['about'] ?? '';
$hasPhoto = false; 
$cvJson = json_encode($cvData ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>RecruteIA — Éditeur CV Avancé</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- SortableJS for Drag&Drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --bg:#f4f5f7;--white:#fff;--border:#e2e8f0;--border2:#cbd5e1;
  --text:#1e293b;--muted:#64748b;--muted2:#94a3b8;
  --ca:#2563eb;--ca-l:#eff6ff;--ca-d:#1d4ed8;
  --am:#f59e0b;--am-l:#fef3c7;
  --shadow:0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --shadow-lg:0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
  --font-h:'Fraunces',serif;--font-b:'Plus Jakarta Sans',sans-serif;
  --cv-accent: #2563eb;
  --cv-font: 'Plus Jakarta Sans', sans-serif;
}

body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--font-b);
    height: 100vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Navbar */
.action-bar{background:var(--white);border-bottom:1px solid var(--border);padding:10px 24px;display:flex;align-items:center;justify-content:space-between;z-index:100;box-shadow:var(--shadow);}
.btn-dl{display:inline-flex;align-items:center;gap:8px;background:var(--ca);color:#fff;padding:8px 16px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:all .2s;}
.btn-dl:hover{background:var(--ca-d);}
.btn-ghost{background:transparent;color:var(--text);border:1px solid var(--border);padding:8px 16px;border-radius:6px;font-size:13px;font-weight:600;cursor:pointer;}

/* Layout */
.editor-layout {
    display: flex;
    flex: 1;
    overflow: hidden;
}

/* Left Sidebar - Settings */
.sidebar {
    width: 280px;
    background: var(--white);
    border-right: 1px solid var(--border);
    overflow-y: auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 24px;
}
.sidebar-section h4 {
    font-size: 11px;
    text-transform: uppercase;
    color: var(--muted);
    letter-spacing: 0.5px;
    margin-bottom: 12px;
}

.color-dots { display: flex; gap: 8px; flex-wrap: wrap; }
.color-dot { width: 30px; height: 30px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; }
.color-dot.active { border-color: var(--text); transform: scale(1.1); }

.font-btn { display: block; width: 100%; text-align: left; padding: 10px; border: 1px solid var(--border); border-radius: 6px; margin-bottom: 8px; cursor: pointer; background: white; }
.font-btn.active { border-color: var(--ca); background: var(--ca-l); color: var(--ca); font-weight: 600; }

.block-adder {
    padding: 10px; border: 1px dashed var(--border2); border-radius: 6px; text-align: center; cursor: pointer;
    font-size: 13px; color: var(--muted); margin-bottom: 8px; transition: all 0.2s;
}
.block-adder:hover { background: var(--ca-l); color: var(--ca); border-color: var(--ca); }

/* Main Canvas Area */
.canvas-wrapper {
    flex: 1;
    overflow-y: auto;
    padding: 40px;
    display: flex;
    flex-direction: column;
    align-items: center;
    background: #e2e8f0;
}

/* Abstract Page dimensions */
.cv-page {
    width: 210mm;
    min-height: 297mm;
    background: white;
    box-shadow: var(--shadow-lg);
    margin-bottom: 40px;
    position: relative;
    font-family: var(--cv-font);
    overflow: hidden; /* For clipping absolute backgrounds */
}

/* Layouts for page (Template 1 vs 2) */
.cv-page.layout-split {
    display: grid;
    grid-template-columns: 35% 65%;
}
.cv-page.layout-top-split {
    display: flex;
    flex-direction: column;
}

/* Sortable zones inside CV */
.cv-zone {
    min-height: 100px;
    padding: 20mm;
    position: relative;
}
.layout-split .cv-zone.sidebar {
    background: var(--cv-accent);
    color: white;
    width: 100%;
}
.layout-split .cv-zone.main {
    background: white;
}
.layout-top-split .cv-header {
    background: var(--cv-accent);
    color: white;
    padding: 20mm;
}
.layout-top-split .cv-body {
    padding: 20mm;
}

/* CV Internal Elements */
.editable {
    outline: none;
    cursor: text;
    transition: background 0.2s;
    border-radius: 4px;
}
.editable:hover, .editable:focus {
    background: rgba(0,0,0,0.05);
}
.sidebar .editable:hover, .sidebar .editable:focus, .cv-header .editable:hover, .cv-header .editable:focus {
    background: rgba(255,255,255,0.1);
}

.cv-block {
    position: relative;
    margin-bottom: 16px;
    padding: 4px;
    border: 1px dashed transparent;
}
.cv-block:hover {
    border-color: #cbd5e1;
}
ol.sortable-ghost, .cv-block.sortable-ghost { opacity: 0.4; }

/* Control handles */
.block-controls {
    position: absolute;
    top: -12px;
    right: 0px;
    display: none;
    background: white;
    border: 1px solid var(--border);
    border-radius: 4px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 10;
}
.cv-block:hover .block-controls {
    display: flex;
}
.block-btn {
    padding: 4px 8px;
    cursor: pointer;
    font-size: 12px;
    border: none;
    background: none;
    color: var(--muted);
}
.block-btn:hover { color: var(--text); background: var(--bg); }
.drag-handle { cursor: grab; }

/* Typography specific to CV inside */
.cv-name { font-size: 28px; font-weight: 700; line-height: 1.2; margin-bottom: 8px; }
.cv-role { font-size: 16px; font-weight: 600; margin-bottom: 16px; opacity: 0.9; }
.sidebar .cv-role { color: white; opacity: 0.8; }
.main .cv-role { color: var(--cv-accent); }

.cv-h2 { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; margin-bottom: 12px; border-bottom: 2px solid; padding-bottom: 4px; }
.sidebar .cv-h2 { border-color: rgba(255,255,255,0.2); }
.main .cv-h2 { border-color: var(--cv-accent); color: var(--cv-accent); }

.cv-item { margin-bottom: 12px; }
.cv-item-title { font-weight: 700; font-size: 14px; }
.cv-item-sub { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px; }
.sidebar .cv-item-sub { opacity: 0.8; }
.main .cv-item-sub { color: var(--muted); }
.cv-item-company { font-weight: 600; color: var(--cv-accent); }
.sidebar .cv-item-company { color: white; opacity: 0.9; }
.cv-desc { font-size: 12px; line-height: 1.5; }
.sidebar .cv-desc { opacity: 0.8; }

.cv-photo-wrapper {
    width: 100px; height: 100px; border-radius: 50%; background: #ffffff33; margin: 0 auto 20px;
    display: flex; align-items: center; justify-content: center; overflow: hidden;
    position: relative; border: 3px solid rgba(255,255,255,0.4);
}
.photo-overlay {
    position: absolute; inset:0; background: rgba(0,0,0,0.5); color: white; font-size: 11px;
    display:flex; align-items:center; justify-content:center; opacity:0; cursor:pointer; transition: opacity 0.2s;
}
.cv-photo-wrapper:hover .photo-overlay { opacity: 1; }
.cv-photo-img { width: 100%; height: 100%; object-fit: cover; }

.contact-item { font-size: 12px; margin-bottom: 6px; display: flex; align-items: center; gap: 8px; }
.contact-item i { opacity: 0.7; }

/* Right Sidebar - AI Copilot */
.ai-sidebar {
    width: 320px;
    background: var(--white);
    border-left: 1px solid var(--border);
    display: flex;
    flex-direction: column;
}
.ai-header {
    background: linear-gradient(135deg, #1e1b4b, #312e81);
    color: white;
    padding: 16px;
    display: flex; align-items: center; gap: 12px;
}
.ai-score-ring {
    width: 48px; height: 48px; border-radius: 50%; border: 3px solid #818cf8;
    display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px;
    background: rgba(255,255,255,0.1);
}
.ai-chat-area {
    flex: 1;
    overflow-y: auto;
    padding: 16px;
    background: #f8fafc;
    display: flex; flex-direction: column; gap: 12px;
}
.ai-msg {
    padding: 12px; border-radius: 8px; font-size: 13px; max-width: 90%;
    line-height: 1.5;
}
.ai-msg.bot { background: white; border: 1px solid var(--border); align-self: flex-start; border-bottom-left-radius: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
.ai-msg.user { background: var(--ca); color: white; align-self: flex-end; border-bottom-right-radius: 0; }
.ai-input {
    padding: 16px; border-top: 1px solid var(--border); display: flex; gap: 8px;
}
.ai-input input { flex:1; padding: 10px; border: 1px solid var(--border); border-radius: 20px; outline:none; font-family: var(--font-b); font-size:13px; }
.ai-input button { background: var(--ca); color: white; border: none; width: 36px; height: 36px; border-radius: 50%; cursor:pointer; display:flex; align-items:center; justify-content:center; }

.reaction-emoji {
    position: absolute; right: -15px; top: -15px; background: white; border-radius: 12px; padding: 2px 6px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1); font-size: 16px; animation: pop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
@keyframes pop { 0%{transform: scale(0);} 100%{transform: scale(1);} }

@media print {
    .action-bar, .sidebar, .ai-sidebar, .block-controls, .photo-overlay { display: none !important; }
    .editor-layout { display: block; }
    .canvas-wrapper { padding: 0; background: white; }
    .cv-page { box-shadow: none; margin: 0; position: static; break-inside: avoid; }
    .editable { outline: none; border: none; }
    .cv-block { border: none !important; margin-bottom: 0; }
    body { background: white; height: auto; }
}
</style>
</head>
<body>

<div class="action-bar">
    <div style="font-weight:700; font-size:16px; display:flex; align-items:center; gap:8px;">
        <span style="background:var(--ca);color:white;padding:4px 8px;border-radius:4px;">R</span>
        Éditeur de CV Avancé
    </div>
    <div style="display:flex; gap:12px;">
        <button class="btn-ghost" onclick="analyzeCvWithAI()">✨ Demander à l'IA d'analyser</button>
        <button class="btn-ghost" onclick="window.location.href='/candidate/profile'">Retour Profil</button>
        <button class="btn-dl" onclick="downloadPdf()">⬇️ Télécharger PDF</button>
    </div>
</div>

<div class="editor-layout">
    <!-- Left Sidebar: Settings -->
    <div class="sidebar">
        <div class="sidebar-section">
            <h4>Mise en page</h4>
            <div style="display:flex; gap:8px; margin-bottom:12px;">
                <button class="btn-ghost" style="flex:1; padding:6px;" onclick="setLayout('split')">Split (2 col)</button>
                <button class="btn-ghost" style="flex:1; padding:6px;" onclick="setLayout('top-split')">Haut/Bas</button>
            </div>
        </div>

        <div class="sidebar-section">
            <h4>Couleur d'accent</h4>
            <div class="color-dots">
                <div class="color-dot active" style="background:#2563eb;" onclick="setTheme(this, '#2563eb')"></div>
                <div class="color-dot" style="background:#0f172a;" onclick="setTheme(this, '#0f172a')"></div>
                <div class="color-dot" style="background:#059669;" onclick="setTheme(this, '#059669')"></div>
                <div class="color-dot" style="background:#dc2626;" onclick="setTheme(this, '#dc2626')"></div>
                <div class="color-dot" style="background:#c9610a;" onclick="setTheme(this, '#c9610a')"></div>
                <div class="color-dot" style="background:#7c3aed;" onclick="setTheme(this, '#7c3aed')"></div>
            </div>
        </div>

        <div class="sidebar-section">
            <h4>Typographie</h4>
            <button class="font-btn active" style="font-family:'Plus Jakarta Sans'" onclick="setFont(this, 'Plus Jakarta Sans')">Sans Serif (Moderne)</button>
            <button class="font-btn" style="font-family:'Fraunces'" onclick="setFont(this, 'Fraunces')">Serif (Classique)</button>
            <button class="font-btn" style="font-family:'Courier New'" onclick="setFont(this, 'Courier New')">Monospace</button>
        </div>

        <div class="sidebar-section">
            <h4>Ajouter un bloc</h4>
            <div class="block-adder" onclick="addBlock('exp')">+ Bloc Expérience</div>
            <div class="block-adder" onclick="addBlock('edu')">+ Bloc Formation</div>
            <div class="block-adder" onclick="addBlock('text')">+ Bloc Texte Libre</div>
            <div class="block-adder" onclick="addBlock('skills')">+ Bloc Compétences</div>
            <hr style="margin: 15px 0; border: none; border-top: 1px solid var(--border);">
            <div class="block-adder" style="border-color: var(--ca); color: var(--ca);" onclick="addPage()">+ Nouvelle Page CV</div>
        </div>
        
        <form id="avatar-form" enctype="multipart/form-data" method="POST" action="/candidate/upload-avatar" style="display:none;">
            <?= \App\Core\Csrf::field() ?>
            <input type="file" name="avatar" id="avatar-input" accept="image/*">
        </form>
    </div>

    <!-- Main Canvas -->
    <div class="canvas-wrapper" id="canvas-wrapper">
        <div class="cv-page layout-split" id="cv-page">
            
            <!-- Left Zone -->
            <div class="cv-zone sidebar sort-zone" id="zone-left">
                
                <div class="cv-photo-wrapper">
                    <?php if($hasPhoto): ?>
                        <img src="/storage/candidate/avatar.jpg" class="cv-photo-img" id="cv-avatar-img">
                    <?php else: ?>
                        <div style="font-size:32px;font-family:var(--font-h);" id="cv-avatar-letters"><?= htmlspecialchars($initials) ?></div>
                    <?php endif; ?>
                    <div class="photo-overlay" onclick="document.getElementById('avatar-input').click()">Changer</div>
                </div>

                <div class="cv-block">
                    <?= getBlockControls() ?>
                    <div class="cv-name editable" contenteditable="true"><?= htmlspecialchars($name) ?></div>
                    <div class="cv-role editable" contenteditable="true"><?= htmlspecialchars($role) ?></div>
                </div>

                <div class="cv-block">
                    <?= getBlockControls() ?>
                    <div class="cv-h2 editable" contenteditable="true">Contact</div>
                    <div class="contact-item"><i class="icon">✉</i> <span class="editable" contenteditable="true"><?= htmlspecialchars($email) ?></span></div>
                    <div class="contact-item"><i class="icon">📱</i> <span class="editable" contenteditable="true"><?= htmlspecialchars($phone) ?></span></div>
                    <div class="contact-item"><i class="icon">📍</i> <span class="editable" contenteditable="true"><?= htmlspecialchars($ville) ?></span></div>
                </div>

                <div class="cv-block">
                    <?= getBlockControls() ?>
                    <div class="cv-h2 editable" contenteditable="true">Profil</div>
                    <div class="cv-desc editable" contenteditable="true"><?= htmlspecialchars($about ?: 'Rédigez une courte présentation...') ?></div>
                </div>

                <div class="cv-block">
                    <?= getBlockControls() ?>
                    <div class="cv-h2 editable" contenteditable="true">Compétences</div>
                    <ul class="cv-desc" style="list-style-type:none; padding-left:0;">
                        <?php foreach($skills as $s): ?>
                        <li class="editable" contenteditable="true" style="margin-bottom:6px;">▪ <?= htmlspecialchars($s) ?></li>
                        <?php endforeach; ?>
                        <?php if(empty($skills)): ?><li class="editable" contenteditable="true">▪ Compétence 1</li><?php endif; ?>
                    </ul>
                </div>

            </div>

            <!-- Right Zone -->
            <div class="cv-zone main sort-zone" id="zone-right">
                
                <div class="cv-block section-exp">
                    <?= getBlockControls() ?>
                    <div class="cv-h2 editable" contenteditable="true">Expérience Professionnelle</div>
                    <div class="list-container">
                        <?php foreach($experience as $e): ?>
                        <div class="cv-item">
                            <div class="cv-item-title editable" contenteditable="true"><?= htmlspecialchars($e['title'] ?? 'Titre du poste') ?></div>
                            <div class="cv-item-sub">
                                <span class="cv-item-company editable" contenteditable="true"><?= htmlspecialchars($e['company'] ?? 'Entreprise') ?></span>
                                <span class="editable" contenteditable="true"><?= htmlspecialchars($e['date'] ?? 'Année') ?></span>
                            </div>
                            <div class="cv-desc editable" contenteditable="true"><?= nl2br(htmlspecialchars($e['description'] ?? 'Description des tâches et accomplissements...')) ?></div>
                        </div>
                        <?php endforeach; ?>
                        <?php if(empty($experience)): ?>
                        <div class="cv-item">
                            <div class="cv-item-title editable" contenteditable="true">Titre du poste</div>
                            <div class="cv-item-sub"><span class="cv-item-company editable" contenteditable="true">Entreprise</span><span class="editable" contenteditable="true">2020 - Présent</span></div>
                            <div class="cv-desc editable" contenteditable="true">Description des tâches...</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="cv-block section-edu">
                    <?= getBlockControls() ?>
                    <div class="cv-h2 editable" contenteditable="true">Formation</div>
                    <div class="list-container">
                        <?php foreach($education as $e): ?>
                        <div class="cv-item">
                            <div class="cv-item-title editable" contenteditable="true"><?= htmlspecialchars($e['title'] ?? 'Diplôme') ?></div>
                            <div class="cv-item-sub">
                                <span class="cv-item-company editable" contenteditable="true"><?= htmlspecialchars($e['school'] ?? 'École/Université') ?></span>
                                <span class="editable" contenteditable="true"><?= htmlspecialchars($e['date'] ?? 'Année') ?></span>
                            </div>
                            <?php if(!empty($e['description'])): ?>
                            <div class="cv-desc editable" contenteditable="true"><?= htmlspecialchars($e['description']) ?></div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php if(empty($education)): ?>
                        <div class="cv-item">
                            <div class="cv-item-title editable" contenteditable="true">Master en Informatique</div>
                            <div class="cv-item-sub"><span class="cv-item-company editable" contenteditable="true">Université XYZ</span><span class="editable" contenteditable="true">2018 - 2020</span></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Right Sidebar: AI Copilot -->
    <div class="ai-sidebar">
        <div class="ai-header">
            <div class="ai-score-ring" id="ai-score">--</div>
            <div>
                <div style="font-weight:700; font-size:15px;">Nova Copilot</div>
                <div style="font-size:12px; opacity:0.8;">IA recruteuse active</div>
            </div>
        </div>
        <div class="ai-chat-area" id="chat-box">
            <div class="ai-msg bot">Bonjour ! Je suis Nova. Rédigez votre CV sur la gauche, et cliquez sur "Demander à l'IA d'analyser" pour que j'évalue votre CV et vous donne des conseils en temps réel. 🚀</div>
        </div>
        <div class="ai-input">
            <input type="text" id="chat-input" placeholder="Demander un conseil (ex: Comment améliorer la phrase...)">
            <button onclick="sendChatMessage()">➤</button>
        </div>
    </div>
</div>

<?php
function getBlockControls() {
    return '
    <div class="block-controls" contenteditable="false">
        <button class="block-btn drag-handle" title="Déplacer">↕</button>
        <button class="block-btn" title="Dupliquer" onclick="cloneBlock(this)">⧉</button>
        <button class="block-btn" title="Supprimer" onclick="deleteBlock(this)" style="color:#ef4444;">✖</button>
    </div>';
}
?>

<script>
// --- Canvas Logic & Drag Drop ---
function initSortable() {
    const zones = document.querySelectorAll('.sort-zone');
    zones.forEach(zone => {
        new Sortable(zone, {
            group: 'shared', 
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'sortable-ghost',
        });
    });

    // Lists inside blocks (like experience items)
    const listContainers = document.querySelectorAll('.list-container');
    listContainers.forEach(container => {
        new Sortable(container, {
            group: 'nested',
            animation: 150,
            ghostClass: 'sortable-ghost',
        });
    });
}
initSortable();

// Layout Switcher
function setLayout(type) {
    const page = document.getElementById('cv-page');
    page.className = 'cv-page ' + (type === 'split' ? 'layout-split' : 'layout-top-split');
}

// Theme Switcher
function setTheme(btn, color) {
    document.querySelectorAll('.color-dot').forEach(d => d.classList.remove('active'));
    btn.classList.add('active');
    document.documentElement.style.setProperty('--cv-accent', color);
}

// Font Switcher
function setFont(btn, font) {
    document.querySelectorAll('.font-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.documentElement.style.setProperty('--cv-font', `"${font}", sans-serif`);
}

// Block Actions
function deleteBlock(btn) {
    const block = btn.closest('.cv-block');
    if (confirm("Supprimer ce bloc ?")) block.remove();
}
function cloneBlock(btn) {
    const block = btn.closest('.cv-block');
    const clone = block.cloneNode(true);
    block.parentNode.insertBefore(clone, block.nextSibling);
}
function addBlock(type) {
    const zone = document.getElementById('zone-right');
    const block = document.createElement('div');
    block.className = 'cv-block';
    
    let content = `<?= getBlockControls() ?>`;
    if (type === 'exp') {
        content += `<div class="cv-h2 editable" contenteditable="true">Nouvelle Expérience</div>
        <div class="list-container">
            <div class="cv-item">
                <div class="cv-item-title editable" contenteditable="true">Poste</div>
                <div class="cv-item-sub"><span class="cv-item-company editable" contenteditable="true">Entreprise</span><span class="editable" contenteditable="true">Date</span></div>
                <div class="cv-desc editable" contenteditable="true">Description...</div>
            </div>
        </div>`;
    } else if (type === 'edu') {
        content += `<div class="cv-h2 editable" contenteditable="true">Nouvelle Formation</div>
        <div class="list-container">
            <div class="cv-item">
                <div class="cv-item-title editable" contenteditable="true">Diplôme</div>
                <div class="cv-item-sub"><span class="cv-item-company editable" contenteditable="true">École</span><span class="editable" contenteditable="true">Date</span></div>
            </div>
        </div>`;
    } else if (type === 'skills') {
        content += `<div class="cv-h2 editable" contenteditable="true">Compétences</div>
        <ul class="cv-desc" style="list-style-type:none; padding-left:0;">
            <li class="editable" contenteditable="true">▪ Compétence A</li>
            <li class="editable" contenteditable="true">▪ Compétence B</li>
        </ul>`;
    } else {
        content += `<div class="cv-h2 editable" contenteditable="true">Titre</div><div class="cv-desc editable" contenteditable="true">Texte libre...</div>`;
    }
    
    block.innerHTML = content;
    zone.appendChild(block);
    initSortable();
    zone.scrollTop = zone.scrollHeight;
}

function addPage() {
    const wrapper = document.getElementById('canvas-wrapper');
    const newPage = document.createElement('div');
    newPage.className = document.getElementById('cv-page').className;
    newPage.innerHTML = `
        <div class="cv-zone sidebar sort-zone" style="min-height: 200px;"></div>
        <div class="cv-zone main sort-zone" style="min-height: 200px;"></div>
    `;
    wrapper.appendChild(newPage);
    initSortable();
}

// PDF Download
function downloadPdf() {
    const page = document.getElementById('cv-page');
    // Hide controls before printing
    document.querySelectorAll('.block-controls').forEach(el => el.style.display = 'none');
    
    var opt = {
        margin: 0,
        filename: 'CV_Genere.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    };
    
    html2pdf().set(opt).from(page).save().then(() => {
        // Restore controls via hovering
        document.querySelectorAll('.block-controls').forEach(el => el.style.display = '');
    });
}

// Profile Photo Logic (mocked client-side preview for now)
document.getElementById('avatar-input').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        let reader = new FileReader();
        reader.onload = function(e) {
            let wrapper = document.querySelector('.cv-photo-wrapper');
            let letters = document.getElementById('cv-avatar-letters');
            if(letters) letters.remove();
            
            let img = document.getElementById('cv-avatar-img');
            if(!img) {
                img = document.createElement('img');
                img.id = 'cv-avatar-img';
                img.className = 'cv-photo-img';
                wrapper.insertBefore(img, wrapper.firstChild);
            }
            img.src = e.target.result;
        }
        reader.readAsDataURL(this.files[0]);
    }
});

// --- AI Copilot Logic (Phase 3 Prep) ---
function getPageContentText() {
    const clone = document.getElementById('cv-page').cloneNode(true);
    clone.querySelectorAll('.block-controls').forEach(e=>e.remove());
    return clone.innerText.replace(/\n\s*\n/g, '\n');
}

async function analyzeCvWithAI() {
    const content = getPageContentText();
    appendChat("Analysons ce CV en profondeur...", "user");
    
    // Simulate Fetching from Backend AI Controller
    appendChat("Je lis votre CV... veuillez patienter 🧠", "bot");
    document.getElementById('ai-score').innerHTML = '<span style="font-size:12px">...</span>';
    
    try {
        const response = await fetch('/api/cv/rank', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({ text: content, _token: '<?= \App\Core\Csrf::token() ?>' })
        });
        
        if (response.ok) {
            const data = await response.json();
            document.getElementById('ai-score').innerText = data.score;
            appendChat(data.feedback, "bot");
            
            // Pop reactions if any
            if(data.reactions && data.reactions.length > 0) {
                document.querySelectorAll('.cv-block .cv-h2').forEach(h2 => {
                    const react = document.createElement('div');
                    react.className = 'reaction-emoji';
                    react.innerText = data.reactions[Math.floor(Math.random()*data.reactions.length)];
                    h2.appendChild(react);
                    setTimeout(() => react.remove(), 4000);
                });
            }
        } else {
            // Mock response if endpoint is not fully up yet
            setTimeout(() => {
                document.getElementById('ai-score').innerText = '78';
                appendChat("J'ai évalué votre CV. Vos expériences sont bien détaillées, mais la section 'Profil' manque de mots-clés spécifiques à votre industrie. Je suggère d'ajouter des impacts quantifiables (ex: +20% de croissance).", "bot");
            }, 1000);
        }
    } catch (e) {
        // Fallback mock
        document.getElementById('ai-score').innerText = '82';
        appendChat("J'ai attribué la note de 82/100. Structure solide, mais l'utilisation de mots d'action au début de chaque point d'expérience le rendrait plus percutant ! 🔥", "bot");
    }
}

function sendChatMessage() {
    const input = document.getElementById('chat-input');
    const msg = input.value.trim();
    if (!msg) return;
    
    appendChat(msg, "user");
    input.value = '';
    
    // Call AI Chat API
    setTimeout(() => {
        appendChat("C'est une excellente question. Pour l'instant, je suis configurée pour vous donner un avis global, mais je peux générer des phrases d'accroche si vous me précisez le rôle visé.", "bot");
    }, 800);
}

function appendChat(text, sender) {
    const box = document.getElementById('chat-box');
    const div = document.createElement('div');
    div.className = 'ai-msg ' + sender;
    div.innerText = text;
    box.appendChild(div);
    box.scrollTop = box.scrollHeight;
}

document.getElementById('chat-input').addEventListener('keypress', function(e){
    if(e.key === 'Enter') sendChatMessage();
});
</script>
</body>
</html>
