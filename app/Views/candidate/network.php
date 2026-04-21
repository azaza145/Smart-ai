<?php $this->layout('candidate', [
    'title' => $title ?? 'Mon Réseau',
    'hero_title' => $hero_title ?? '',
    'hero_sub' => $hero_sub ?? '',
    'hero_desc' => $hero_desc ?? ''
]); ?>

<div class="network-container">
    <div class="network-tabs">
        <button class="network-tab active" onclick="switchTab('suggestions')">Suggestions</button>
        <button class="network-tab" onclick="switchTab('connections')">Mes Connexions (<?= count($connections ?? []) ?>)</button>
    </div>

    <!-- Tab: Suggestions -->
    <div id="tab-suggestions" class="network-content active">
        <h3 class="mb-4">Personnes que vous pourriez connaître</h3>
        <div class="candidate-grid">
            <?php if (empty($suggestions)): ?>
                <div class="empty-state">Aucune suggestion pour le moment.</div>
            <?php else: ?>
                <?php foreach ($suggestions as $sug): 
                    $initials = strtoupper(mb_substr($sug['prenom'] ?? 'C', 0, 1) . mb_substr($sug['nom'] ?? 'V', 0, 1));
                    $name = htmlspecialchars(trim(($sug['prenom'] ?? '') . ' ' . ($sug['nom'] ?? '')) ?: 'Candidat Anonyme');
                ?>
                <div class="candidate-card">
                    <div class="card-cover"></div>
                    <div class="card-avatar"><?= $initials ?></div>
                    <div class="card-info">
                        <h4><?= $name ?></h4>
                        <div class="role"><?= htmlspecialchars($sug['poste_actuel'] ?? 'En recherche d\'opportunités') ?></div>
                        <div class="location">📍 <?= htmlspecialchars($sug['ville'] ?? 'Non spécifié') ?></div>
                    </div>
                    <div class="card-actions">
                        <form method="POST" action="/candidate/network/connect">
                            <?= \App\Core\Csrf::field() ?>
                            <input type="hidden" name="target_id" value="<?= $sug['id'] ?>">
                            <input type="hidden" name="action" value="connect">
                            <button type="submit" class="btn btn-primary btn-block">Se Connecter</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tab: Connections -->
    <div id="tab-connections" class="network-content" style="display:none;">
        <h3 class="mb-4">Vos connexions actives</h3>
        <div class="candidate-grid">
            <?php if (empty($connections)): ?>
                <div class="empty-state">Vous n'avez pas encore de connexions. Développez votre réseau !</div>
            <?php else: ?>
                <?php foreach ($connections as $conn): 
                    $initials = strtoupper(mb_substr($conn['prenom'] ?? 'C', 0, 1) . mb_substr($conn['nom'] ?? 'V', 0, 1));
                    $name = htmlspecialchars(trim(($conn['prenom'] ?? '') . ' ' . ($conn['nom'] ?? '')) ?: 'Candidat Anonyme');
                ?>
                <div class="candidate-card connected">
                    <div class="card-header">
                        <div class="card-avatar-small"><?= $initials ?></div>
                        <div style="flex:1;">
                            <h4><?= $name ?></h4>
                            <div class="role"><?= htmlspecialchars($conn['poste_actuel'] ?? 'En recherche') ?></div>
                        </div>
                        <button class="btn btn-ghost btn-sm" onclick="alert('Chat coming soon!')">✉️</button>
                    </div>
                    <div class="card-actions" style="margin-top: 15px; border-top: 1px solid var(--border); padding-top: 10px;">
                        <span class="text-sm text-muted mb-2 d-block">Connecté depuis peu</span>
                        <div style="display:flex; gap:10px;">
                            <form method="POST" action="/candidate/network/connect" style="flex:1;">
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="target_id" value="<?= $conn['id'] ?>">
                                <input type="hidden" name="action" value="disconnect">
                                <button type="submit" class="btn btn-outline-danger btn-block btn-sm" style="color:var(--danger); border-color:var(--danger);">Retirer</button>
                            </form>
                            <button class="btn btn-outline-ca btn-block btn-sm" style="flex:1;">Profil</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.network-container {
    padding: 20px 0;
}
.network-tabs {
    display: flex;
    gap: 20px;
    border-bottom: 2px solid var(--border);
    margin-bottom: 24px;
}
.network-tab {
    background: none;
    border: none;
    padding: 10px 15px;
    font-size: 15px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
}
.network-tab.active {
    color: var(--ca);
    border-bottom-color: var(--ca);
}
.candidate-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
}
.candidate-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    box-shadow: var(--shadow);
    transition: transform 0.2s;
}
.candidate-card:hover {
    transform: translateY(-3px);
}
.card-cover {
    height: 70px;
    background: linear-gradient(135deg, var(--ca-l), var(--ca));
}
.card-avatar {
    width: 70px;
    height: 70px;
    background: var(--white);
    border: 3px solid var(--white);
    border-radius: 50%;
    position: absolute;
    top: 35px;
    left: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    color: var(--ca);
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.card-info {
    padding: 45px 20px 15px 20px;
}
.card-info h4 {
    margin: 0 0 5px 0;
    font-size: 16px;
    color: var(--text);
}
.card-info .role {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 8px;
    line-height: 1.4;
    max-height: 38px;
    overflow: hidden;
}
.card-info .location {
    font-size: 12px;
    color: var(--muted2);
}
.card-actions {
    padding: 0 20px 20px 20px;
}

/* Specifics for Connected style */
.candidate-card.connected {
    padding: 20px;
}
.candidate-card.connected .card-header {
    display: flex;
    align-items: center;
    gap: 15px;
}
.candidate-card.connected .card-avatar-small {
    width: 48px;
    height: 48px;
    background: var(--ca-l);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: var(--ca);
}
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: var(--white);
    border-radius: 12px;
    border: 1px dashed var(--border);
    color: var(--muted);
}
</style>

<script>
function switchTab(tab) {
    document.querySelectorAll('.network-content').forEach(el => el.style.display = 'none');
    document.querySelectorAll('.network-tab').forEach(el => el.classList.remove('active'));
    
    document.getElementById('tab-' + tab).style.display = 'block';
    event.currentTarget.classList.add('active');
}
</script>
