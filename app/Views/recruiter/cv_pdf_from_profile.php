<?php
/**
 * Structured CV PDF — generated ONLY from canonical profile (single source of truth).
 * Used by recruiter Export to PDF. Never from raw uploaded CV.
 */
$profile = $profile ?? [];
$profile = \App\Services\CandidateProfileSchema::normalizeCandidateProfile($profile);
$contact = $profile['contact'] ?? [];
$name = \App\Services\CandidateProfileSchema::displayValue($profile['full_name'] ?? null);
$jobTitle = \App\Services\CandidateProfileSchema::displayValue($profile['job_title'] ?? null);
$init = 'CV';
if (preg_match('/^(\p{L})\p{L}*\s+(\p{L})/u', $profile['full_name'] ?? '', $m)) {
    $init = strtoupper($m[1] . $m[2]);
}
$roleLine = $jobTitle;
$skills = $profile['skills'] ?? [];
$langs = $profile['languages'] ?? [];
$accent = '#1a346a';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CV — <?= htmlspecialchars($name) ?></title>
    <?php $isPdf = $isPdf ?? true; ?>
    <style>
<?php if ($isPdf): ?>
        @page { margin: 0; }
        * { box-sizing: border-box; margin: 0; padding: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        html, body { height: 100%; margin: 0; padding: 0; outline: none; background: #fff; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; line-height: 1.4; color: #1c1a17; }
        table { width: 100%; height: 100%; border-collapse: collapse; position: relative; z-index: 1; }
        .bg-sidebar { position: fixed; top: 0; left: 0; bottom: 0; width: 28%; background: <?= $accent ?>; z-index: -1; }
        .sidebar { width: 28%; background: transparent; color: #fff; padding: 40px 20px 20px 25px; vertical-align: top; }
        .main { width: 72%; padding: 40px 35px 20px 35px; vertical-align: top; background: #fff; }
<?php else: ?>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { min-height: 100vh; margin: 0; padding: 0; background: #fff; }
        body { font-family: 'Inter', system-ui, Arial, sans-serif; font-size: 12px; line-height: 1.5; color: #1c1a17; }
        table { width: 100%; min-height: 100vh; border-collapse: collapse; }
        .bg-sidebar { display: none; }
        .sidebar { width: 32%; background: <?= $accent ?>; color: #fff; padding: 28px 24px; vertical-align: top; }
        .main { width: 68%; padding: 28px 32px; vertical-align: top; background: #fff; }
<?php endif; ?>

        td, th { word-break: break-word; }
        h2, h3, .cv-section-title { page-break-after: avoid; }
        .cv-item { page-break-inside: avoid; }
        
        .sb-avatar { 
            width: 64px; height: 64px; border-radius: 50%; 
            background: rgba(255,255,255,0.25); border: 2px solid rgba(255,255,255,0.4); 
            margin: 0 auto 16px; display: table;
        }
        .sb-avatar span {
            display: table-cell; vertical-align: middle; text-align: center;
            font-size: 22px; font-weight: bold;
        }

        .sb-name { font-size: 16px; font-weight: bold; text-align: center; margin-bottom: 2px; }
        .sb-role { font-size: 10px; text-align: center; opacity: 0.9; margin-bottom: 20px; }
        .sb-divider { height: 1px; background: rgba(255,255,255,0.25); margin: 16px 0; }
        .sb-section-title { font-size: 9px; font-weight: bold; letter-spacing: 1.2px; text-transform: uppercase; opacity: 0.7; margin-bottom: 10px; }
        .sb-contact-item { font-size: 10px; margin-bottom: 8px; opacity: 0.95; }
        .sb-contact-label { font-weight: bold; opacity: 0.8; margin-right: 4px; }
        
        .sb-skill-row { margin-bottom: 8px; }
        .sb-skill-name { font-size: 10px; margin-bottom: 3px; }
        .sb-skill-bar-wrap { width: 100%; height: 5px; background: rgba(255,255,255,0.25); border-radius: 3px; overflow: hidden; }
        .sb-skill-bar-fill { height: 5px; background: rgba(255,255,255,0.9); border-radius: 3px; }
        .sb-lang-item { font-size: 10px; margin-bottom: 5px; }
        
        .cv-name-main { font-size: 24px; font-weight: bold; color: #1c1a17; margin-bottom: 4px; }
        .cv-role-main { font-size: 12px; color: <?= $accent ?>; font-weight: 600; margin-bottom: 24px; }
        .cv-section { margin-bottom: 20px; }
        .cv-section:last-child { margin-bottom: 0; }
        .cv-section-title { display: block; font-size: 10px; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase; color: <?= $accent ?>; border-bottom: 2px solid <?= $accent ?>; padding-bottom: 4px; margin-bottom: 12px; }
        .cv-item { margin-bottom: 14px; padding-left: 14px; border-left: 2px solid #e0e0e0; }
        .cv-item-title { font-weight: bold; font-size: 13px; color: #1c1a17; }
        .cv-item-company { font-size: 11px; color: <?= $accent ?>; font-weight: 600; margin: 3px 0; }
        .cv-item-desc { font-size: 11px; color: #4a4a4a; line-height: 1.5; }
        .cv-item-date { font-size: 10px; color: #777; }
        .cv-chip { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 10px; font-weight: 600; background: #e7edf5; color: <?= $accent ?>; border: 1px solid rgba(26,52,106,0.2); margin: 3px 5px 3px 0; }
    </style>
</head>
<body>
<?php if ($isPdf): ?>
<div class="bg-sidebar"></div>
<?php endif; ?>
<table>
<tr>
<td class="sidebar">
    <div class="sb-avatar"><span><?= htmlspecialchars($init) ?></span></div>
    <div class="sb-name"><?= htmlspecialchars($name) ?></div>
    <div class="sb-role"><?= htmlspecialchars($roleLine) ?></div>
    <div class="sb-divider"></div>
    <div class="sb-section-title">CONTACT</div>
    <?php if (\App\Services\CandidateProfileSchema::displayValue($contact['email'] ?? null) !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER) { ?><div class="sb-contact-item"><span class="sb-contact-label">E:</span> <?= htmlspecialchars($contact['email']) ?></div><?php } ?>
    <?php if (\App\Services\CandidateProfileSchema::displayValue($contact['phone'] ?? null) !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER) { ?><div class="sb-contact-item"><span class="sb-contact-label">Tél:</span> <?= htmlspecialchars($contact['phone']) ?></div><?php } ?>
    <?php if (\App\Services\CandidateProfileSchema::displayValue($contact['city'] ?? null) !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER) { ?><div class="sb-contact-item"><span class="sb-contact-label">Lieu:</span> <?= htmlspecialchars($contact['city']) ?></div><?php } ?>
    <?php if (trim((string)($contact['linkedin'] ?? '')) !== '') { ?><div class="sb-contact-item"><span class="sb-contact-label">Lin:</span> <a href="<?= htmlspecialchars($contact['linkedin']) ?>" style="color:inherit;">LinkedIn</a></div><?php } ?>
    <?php if (count($skills) > 0) { ?>
    <div class="sb-divider"></div>
    <div class="sb-section-title">COMPÉTENCES</div>
    <?php foreach (array_slice($skills, 0, 8) as $i => $s) { $w = (int) max(70, 92 - $i * 4); ?>
    <div class="sb-skill-row"><div class="sb-skill-name"><?= htmlspecialchars($s) ?></div><div class="sb-skill-bar-wrap"><div class="sb-skill-bar-fill" style="width:<?= $w ?>%;"></div></div></div>
    <?php } ?>
    <?php } ?>
    <?php if (count($langs) > 0) { ?>
    <div class="sb-divider"></div>
    <div class="sb-section-title">LANGUES</div>
    <?php foreach (array_slice($langs, 0, 5) as $l) { ?><div class="sb-lang-item"><?= htmlspecialchars($l) ?></div><?php } ?>
    <?php } ?>
</td>
<td class="main" style="vertical-align: top;">
    <?php
    $summary = \App\Services\CandidateProfileSchema::displayValue($profile['summary'] ?? null);
    $hasSummary = $summary !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER && trim((string)$summary) !== '';
    if ($hasSummary) { ?>
    <div class="cv-section" style="margin-top:0;">
        <div class="cv-section-title">À PROPOS</div>
        <div class="cv-item-desc" style="padding-left:0;border-left:none;"><?= nl2br(htmlspecialchars($summary)) ?></div>
    </div>
    <?php } ?>

    <?php if (count($profile['experience'] ?? []) > 0) { ?>
    <div class="cv-section">
        <div class="cv-section-title">EXPÉRIENCE</div>
        <?php foreach ($profile['experience'] as $e) {
            $title = \App\Services\CandidateProfileSchema::displayValue($e['title'] ?? null);
            $company = \App\Services\CandidateProfileSchema::displayValue($e['company'] ?? null);
            $duration = \App\Services\CandidateProfileSchema::displayValue($e['duration'] ?? null);
            $desc = \App\Services\CandidateProfileSchema::displayValue($e['description'] ?? null);
        ?>
        <div class="cv-item">
            <div class="cv-item-title"><?= htmlspecialchars($title) ?></div>
            <div class="cv-item-company"><?= htmlspecialchars($company) ?><?= $duration !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER ? ' · ' . htmlspecialchars($duration) : '' ?></div>
            <?php if ($desc !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER) { ?><div class="cv-item-desc"><?= nl2br(htmlspecialchars($desc)) ?></div><?php } ?>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    <?php if (count($profile['education'] ?? []) > 0) { ?>
    <div class="cv-section">
        <div class="cv-section-title">FORMATION</div>
        <?php foreach ($profile['education'] as $ed) {
            $degree = \App\Services\CandidateProfileSchema::displayValue($ed['degree'] ?? null);
            $school = \App\Services\CandidateProfileSchema::displayValue($ed['school'] ?? null);
            $year = \App\Services\CandidateProfileSchema::displayValue($ed['year'] ?? null);
        ?>
        <div class="cv-item">
            <div class="cv-item-title"><?= htmlspecialchars($degree) ?></div>
            <div class="cv-item-company"><?= htmlspecialchars($school) ?><?= $year !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER ? ' · ' . htmlspecialchars($year) : '' ?></div>
            <?php $details = \App\Services\CandidateProfileSchema::displayValue($ed['details'] ?? null); if ($details !== \App\Services\CandidateProfileSchema::EMPTY_PLACEHOLDER) { ?><div class="cv-item-desc"><?= nl2br(htmlspecialchars($details)) ?></div><?php } ?>
        </div>
        <?php } ?>
    </div>
    <?php } ?>

    <?php if (count($profile['projects'] ?? []) > 0) { ?>
    <div class="cv-section">
        <div class="cv-section-title">PROJETS</div>
        <div class="cv-item"><div class="cv-item-desc"><?= nl2br(htmlspecialchars(implode("\n", $profile['projects']))) ?></div></div>
    </div>
    <?php } ?>

    <?php if (count($profile['certifications'] ?? []) > 0) { ?>
    <div class="cv-section">
        <div class="cv-section-title">CERTIFICATIONS</div>
        <p><?php foreach (array_slice($profile['certifications'], 0, 8) as $cert) { ?><span class="cv-chip"><?= htmlspecialchars($cert) ?></span><?php } ?></p>
    </div>
    <?php } ?>
</td>
</tr>
</table>
</body>
</html>
