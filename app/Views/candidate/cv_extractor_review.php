<form method="POST" action="/candidate/upload-cv/review" class="review-wrapper">
    <?= \App\Core\Csrf::field() ?>
    
    <div class="split-view">
        <div class="cv-preview">
            <h3>Visualisation du CV Original</h3>
            <?php
                $basePath = dirname(__DIR__, 3);
                $relPath = $cv['file_path'] ?? '';
                $isPdf = strtolower(pathinfo($relPath, PATHINFO_EXTENSION)) === 'pdf';
            ?>
            <?php if ($isPdf): ?>
                <iframe src="/candidate/profile/cv/<?= htmlspecialchars($cv['id']) ?>" type="application/pdf" width="100%" height="800px" style="border:1px solid var(--border); border-radius: 8px;"></iframe>
            <?php else: ?>
                <img src="/candidate/profile/cv/<?= htmlspecialchars($cv['id']) ?>" alt="CV" style="max-width:100%; border:1px solid var(--border); border-radius: 8px;">
            <?php endif; ?>
        </div>
        
        <div class="cv-editable-fields">
            <h3>Données extraites par l'IA</h3>
            <p class="text-sm text-muted mb-4">Veuillez vérifier et corriger les informations extraites de votre CV avant de générer votre design.</p>
            
            <div class="form-group mb-3">
                <label>Nom Complet</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($extracted['prenom'] ?? '') ?>" placeholder="Prénom">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($extracted['nom'] ?? '') ?>" placeholder="Nom">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label>Contact</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($extracted['email'] ?? '') ?>" placeholder="Email">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($extracted['telephone'] ?? '') ?>" placeholder="Téléphone">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label>Emplacement & Âge</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($extracted['ville'] ?? '') ?>" placeholder="Ville">
                    </div>
                    <div class="col-md-6">
                        <input type="number" name="age" class="form-control" value="<?= htmlspecialchars($extracted['age'] ?? '') ?>" placeholder="Âge">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label>Poste & Entreprise</label>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="poste_actuel" class="form-control" value="<?= htmlspecialchars($extracted['poste_actuel'] ?? '') ?>" placeholder="Poste actuel">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="entreprise_actuelle" class="form-control" value="<?= htmlspecialchars($extracted['entreprise_actuelle'] ?? '') ?>" placeholder="Entreprise actuelle">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label>Expérience (Années)</label>
                <input type="number" name="experience_annees" class="form-control" value="<?= htmlspecialchars($extracted['experience_annees'] ?? '') ?>" placeholder="Ex: 5">
            </div>

            <div class="form-group mb-3">
                <label>Compétences Techniques</label>
                <textarea name="competences_techniques_raw" class="form-control" rows="3"><?= htmlspecialchars($extracted['competences_techniques_raw'] ?? '') ?></textarea>
                <small class="form-text text-muted">Séparez les compétences par des virgules.</small>
            </div>

            <div class="form-group mb-3">
                <label>Détail de l'expérience</label>
                <textarea name="experience_detail_raw" class="form-control" rows="5"><?= htmlspecialchars($extracted['experience_detail_raw'] ?? '') ?></textarea>
            </div>
            
            <?php if ($isCanonical && isset($extracted['experiences'])): ?>
                <input type="hidden" name="experiences_json" value="<?= htmlspecialchars(json_encode($extracted['experiences'])) ?>">
            <?php endif; ?>
            <?php if ($isCanonical && isset($extracted['formations'])): ?>
                <input type="hidden" name="formations_json" value="<?= htmlspecialchars(json_encode($extracted['formations'])) ?>">
            <?php endif; ?>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary btn-block" style="background-color: var(--ca); border-color: var(--ca);">Valider & Voir le CV</button>
            </div>
        </div>
    </div>
</form>

<style>
.review-wrapper {
    background: var(--white);
    padding: 24px;
    border-radius: 12px;
    box-shadow: var(--shadow);
}
.split-view {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
}
.cv-preview {
    background: var(--bg);
    padding: 16px;
    border-radius: 8px;
}
.cv-editable-fields {
    max-height: 850px;
    overflow-y: auto;
    padding-right: 15px;
}
.form-group label {
    font-weight: 600;
    color: var(--ca);
}
@media (max-width: 900px) {
    .split-view {
        grid-template-columns: 1fr;
    }
}
</style>
