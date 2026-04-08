<?php

$st = $application['status'] ?? 'submitted';

// Determine steps progress based on status
$steps = [
    [
        'id' => 1,
        'label' => 'Candidature envoyée',
        'sub' => 'Votre profil a été transmis',
        'done' => true,
        'current' => in_array($st, ['submitted', 'pending'])
    ],
    [
        'id' => 2,
        'label' => 'En cours de traitement',
        'sub' => 'Analyse par le recruteur',
        'done' => in_array($st, ['viewed', 'shortlisted', 'interview', 'accepted', 'rejected']),
        'current' => in_array($st, ['viewed', 'shortlisted', 'interview'])
    ],
    [
        'id' => 3,
        'label' => 'Décision',
        'sub' => $st === 'accepted' ? 'Acceptée 🎉' : ($st === 'rejected' ? 'Refusée' : 'En attente'),
        'done' => in_array($st, ['accepted', 'rejected']),
        'current' => in_array($st, ['accepted', 'rejected'])
    ],
];

// Helper to calculate score colors
$scoreRow = '';
if (isset($score) && $score !== null) {
    if ($score >= 85) {
        $scoreColor = 'var(--ca)';
    } elseif ($score >= 70) {
        $scoreColor = 'var(--am)';
    } else {
        $scoreColor = 'var(--re)';
    }
    $scoreRow = '
    <div style="padding:16px 24px;border-top:1px solid var(--border);display:flex;align-items:center;gap:12px;">
        <span style="font-size:12px;color:var(--muted);white-space:nowrap;">Score IA</span>
        <div class="score-bar" style="flex:1;height:6px;background:var(--border);border-radius:4px;overflow:hidden;">
            <div class="score-fill" style="width:'.$score.'%;height:100%;border-radius:4px;background:'.$scoreColor.';"></div>
        </div>
        <span class="score-v" style="color:'.$scoreColor.';font-weight:700;font-family:var(--font-h);">'.$score.'%</span>
    </div>';
}
?>

<div class="two-col" style="max-width:1000px;margin-bottom:30px;">
    <!-- Timeline tracking -->
    <div>
        <div class="card anim">
            <div class="card-header">
                <div class="card-title"><div class="ci" style="background:#eef2ff;">📊</div>Suivi de candidature</div>
            </div>
            
            <div class="track" id="track-steps" style="padding:24px;">
                <?php foreach ($steps as $step): ?>
                <div class="track-step <?= $step['done'] ? 't-done' : '' ?> <?= $step['current'] && !$step['done'] ? 't-curr' : '' ?>">
                    <div class="tdot"><?= $step['done'] ? '✓' : $step['id'] ?></div>
                    <div>
                        <div class="tl" <?= $step['current'] ? 'style="color:var(--ca);"' : '' ?>><?= $step['label'] ?></div>
                        <div class="ts"><?= $step['sub'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?= $scoreRow ?>
        </div>
        
        <div style="margin-top:16px;">
            <a href="/candidate/applications" class="btn btn-outline-ca">← Retour à mes candidatures</a>
        </div>
    </div>
    
    <!-- Job details -->
    <div>
        <div class="card anim">
            <div class="card-header"><div class="card-title">Détails de l'offre</div></div>
            <div class="card-body">
                <div style="font-weight:600;font-size:15px;margin-bottom:8px;"><?= htmlspecialchars($job['title']) ?></div>
                <?php if (!empty($job['department'])): ?>
                <div style="font-size:12px;color:var(--muted);margin-bottom:14px;"><?= htmlspecialchars($job['department']) ?></div>
                <?php endif; ?>
                
                <?php if (!empty($job['description'])): ?>
                <div style="font-size:13px;line-height:1.6;margin-bottom:16px;white-space:pre-wrap;color:var(--text);"><?= htmlspecialchars($job['description']) ?></div>
                <?php endif; ?>
                
                <div style="padding-top:12px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);">
                    Candidature soumise le : <?= date('d/m/Y à H:i', strtotime($application['created_at'])) ?>
                </div>
            </div>
        </div>
    </div>
</div>
