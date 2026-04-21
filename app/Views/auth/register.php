<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Inscription') ?> — RecruteIA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link href="/css/recruteia.css" rel="stylesheet">
</head>
<body>
<div class="auth-page">
    <div class="auth-card" style="animation: fadeUp .5s ease both;">
        <a href="/" class="auth-logo">Recrute<span>IA</span></a>
        <h1>Créer un compte</h1>
        <p class="sub">Rejoignez RecruteIA en tant que candidat ou recruteur</p>
        <?php if (!empty($errors)) { ?>
        <div class="alert-recruteia alert-danger"><?= htmlspecialchars(is_array($errors) ? implode(' ', $errors) : $errors) ?></div>
        <?php } ?>

        <form method="post" action="/register">
            <?= \App\Core\Csrf::field() ?>
            <div class="field">
                <label>Nom complet</label>
                <input type="text" name="name" value="<?= htmlspecialchars($old['name'] ?? '') ?>" placeholder="Prénom Nom" required autofocus>
            </div>
            <div class="field">
                <label>Adresse email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="vous@exemple.com" required>
            </div>
            <div class="field">
                <label>Je suis un</label>
                <div class="select-wrapper">
                    <select name="role" required>
                        <option value="candidate" <?= (isset($old['role']) && $old['role'] === 'candidate') ? 'selected' : '' ?>>Candidat</option>
                        <option value="recruiter" <?= (isset($old['role']) && $old['role'] === 'recruiter') ? 'selected' : '' ?>>Recruteur</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Mot de passe</label>
                <input type="password" name="password" placeholder="6 caractères minimum" required minlength="6">
            </div>
            <button type="submit" class="btn btn-ca">Créer mon compte →</button>
        </form>

        <div style="text-align:center; margin: 24px 0 16px 0; color: #a1a1aa; font-size: 13px; text-transform: uppercase; font-weight: 600;">ou</div>
        <button type="button" id="btn-google" class="btn" style="background:#fff; color:#3f3f46; border:1px solid #e4e4e7; width:100%; justify-content:center; padding:11px; display:flex; align-items:center; gap:8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
            S'inscrire avec Google
        </button>

        <p class="link" style="margin-top:20px;">Déjà un compte ? <a href="/login">Se connecter</a></p>
    </div>
</div>

<?php
$firebaseConfig = [
    'apiKey' => $_ENV['FIREBASE_API_KEY'] ?? '',
    'authDomain' => $_ENV['FIREBASE_AUTH_DOMAIN'] ?? '',
    'projectId' => $_ENV['FIREBASE_PROJECT_ID'] ?? '',
];
?>
<form id="firebase-form" method="POST" action="/auth/firebase" style="display:none;">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="idToken" id="firebase-id-token">
</form>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getAuth, signInWithPopup, GoogleAuthProvider } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-auth.js";

    const config = <?= json_encode($firebaseConfig) ?>;
    if (config.apiKey) {
        const app = initializeApp(config);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();

        document.getElementById('btn-google').addEventListener('click', async () => {
            try {
                const result = await signInWithPopup(auth, provider);
                const idToken = await result.user.getIdToken();
                document.getElementById('firebase-id-token').value = idToken;
                document.getElementById('firebase-form').submit();
            } catch (error) {
                console.error("Firebase Auth Error:", error);
                alert("Erreur Firebase: " + error.message);
            }
        });
    } else {
        document.getElementById('btn-google').addEventListener('click', () => {
            alert("Firebase n'est pas configuré.");
        });
    }
</script>
</body>
</html>
