<?php $this->layout('candidate', [
    'title' => $title ?? 'Comparaison de Profils',
    'hero_title' => $hero_title ?? '',
    'hero_sub' => $hero_sub ?? '',
    'hero_desc' => $hero_desc ?? ''
]); ?>

<div class="compare-container mt-4">
    <div class="row">
        <!-- Me -->
        <div class="col-md-5">
            <div class="card h-100 compare-card">
                <div class="card-header text-center" style="background:var(--ca-l);">
                    <h5>Moi (<?= htmlspecialchars($me['prenom'].' '.$me['nom']) ?>)</h5>
                    <p class="text-muted"><?= htmlspecialchars($me['poste_actuel'] ?? 'Non spécifié') ?></p>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Expérience:</strong> <?= (int)($me['experience_annees'] ?? 0) ?> ans</li>
                        <li class="list-group-item"><strong>Niveau d'études:</strong> <?= htmlspecialchars($me['niveau_etudes'] ?? 'Non spécifié') ?></li>
                        <li class="list-group-item"><strong>Localisation:</strong> <?= htmlspecialchars($me['ville'] ?? 'Non spécifié') ?></li>
                    </ul>
                    <div class="mt-3">
                        <h6>Compétences clés</h6>
                        <div style="display:flex; flex-wrap:wrap; gap:5px;">
                            <?php foreach($mySkills as $s): ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($s) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VS Graphic -->
        <div class="col-md-2 d-flex align-items-center justify-content-center">
            <div class="vs-circle">VS</div>
        </div>

        <!-- Target -->
        <div class="col-md-5">
            <div class="card h-100 compare-card">
                <div class="card-header text-center" style="background:var(--bg);">
                    <h5><?= htmlspecialchars($target['prenom'].' '.$target['nom']) ?></h5>
                    <p class="text-muted"><?= htmlspecialchars($target['poste_actuel'] ?? 'Non spécifié') ?></p>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Expérience:</strong> <?= (int)($target['experience_annees'] ?? 0) ?> ans</li>
                        <li class="list-group-item"><strong>Niveau d'études:</strong> <?= htmlspecialchars($target['niveau_etudes'] ?? 'Non spécifié') ?></li>
                        <li class="list-group-item"><strong>Localisation:</strong> <?= htmlspecialchars($target['ville'] ?? 'Non spécifié') ?></li>
                    </ul>
                    <div class="mt-3">
                        <h6>Compétences clés</h6>
                        <div style="display:flex; flex-wrap:wrap; gap:5px;">
                            <?php foreach($targetSkills as $s): ?>
                                <span class="badge bg-secondary"><?= htmlspecialchars($s) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Analysis -->
    <div class="card mt-4 ai-analysis-card">
        <div class="card-header" style="background:#1e1b4b; color:white;">
            <div class="d-flex align-items-center gap-2">
                <div class="ci" style="background:rgba(255,255,255,0.2);">🧠</div>
                <h5 class="mb-0">Analyse Comparative IA Copilot</h5>
            </div>
        </div>
        <div class="card-body" style="background:#f8fafc;">
            <?php if (count($commonSkills) > 0): ?>
                <p><strong>Points Communs:</strong> Vous partagez <?= count($commonSkills) ?> compétence(s) en commun (<?= htmlspecialchars(implode(', ', $commonSkills)) ?>). Cela indique un profil similaire et des synergies possibles.</p>
            <?php else: ?>
                <p><strong>Points Communs:</strong> Vous semblez avoir des profils très différents au niveau des compétences.</p>
            <?php endif; ?>
            
            <?php 
                $myExp = (int)($me['experience_annees'] ?? 0);
                $theirExp = (int)($target['experience_annees'] ?? 0);
                if ($myExp > $theirExp) {
                    echo "<p><strong>Expérience:</strong> Vous avez plus d'expérience dans le domaine. Vous pourriez envisager une posture de mentorat si vous entrez en contact !</p>";
                } elseif ($myExp < $theirExp) {
                    echo "<p><strong>Expérience:</strong> Ce profil est plus sénior. Il s'agit d'un excellent contact pour obtenir des conseils sur votre évolution de carrière.</p>";
                } else {
                    echo "<p><strong>Expérience:</strong> Vous avez un niveau d'expérience similaire, ce qui est idéal pour échanger sur vos défis actuels.</p>";
                }
            ?>
        </div>
    </div>
</div>

<style>
.compare-card {
    border-radius: 12px;
    box-shadow: var(--shadow);
    overflow: hidden;
}
.vs-circle {
    width: 60px;
    height: 60px;
    background: var(--ca);
    color: white;
    font-weight: 800;
    font-size: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
    margin: 20px 0;
}
.ai-analysis-card {
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
}
</style>
