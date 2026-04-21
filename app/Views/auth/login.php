<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Connexion') ?> — RecruteIA</title>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="/css/recruteia.css" rel="stylesheet">
    <style>.auth-page{min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;}.auth-card{background:var(--white);border:1px solid var(--border);border-radius:14px;box-shadow:var(--shadow-md);max-width:400px;width:100%;padding:32px 28px;}.auth-card h1{font-family:var(--font-h);font-size:22px;font-weight:700;margin-bottom:6px;}.auth-card .sub{font-size:13px;color:var(--muted);margin-bottom:24px;}.auth-card .field{margin-bottom:16px;}.auth-card .btn{width:100%;justify-content:center;padding:11px;margin-top:8px;}.auth-card .link{font-size:13px;text-align:center;margin-top:20px;}.auth-card .link a{color:var(--ca);font-weight:600;text-decoration:none;}.auth-card .link a:hover{text-decoration:underline;}.auth-logo{margin-bottom:28px;font-family:var(--font-h);font-size:24px;font-weight:700;color:var(--text);}.auth-logo span{color:var(--ca);}</style>
</head>
<body>
<div class="auth-page">
    <div class="auth-card">
        <a href="/" class="auth-logo" style="display:block;text-decoration:none;" title="Retour à l'accueil">Recrute<span>IA</span></a>
        <h1>Connexion</h1>
        <p class="sub">Connectez-vous à votre compte</p>
        <?php if (!empty($errors)) { ?>
            <div class="alert-recruteia alert-danger"><?= htmlspecialchars(is_array($errors) ? implode(' ', $errors) : $errors) ?></div>
        <?php } ?>
        <form method="post" action="/login">
            <?= \App\Core\Csrf::field() ?>
            <div class="field">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
            </div>
            <div class="field">
                <label>Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-ca">Se connecter</button>
        </form>
        
        <div style="text-align:center; margin: 24px 0 16px 0; color: #a1a1aa; font-size: 13px; text-transform: uppercase; font-weight: 600;">ou</div>
        <button type="button" id="btn-google" class="btn" style="background:#fff; color:#3f3f46; border:1px solid #e4e4e7; width:100%; justify-content:center; padding:11px; display:flex; align-items:center; gap:8px;">
            <svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
            S'identifier avec Google
        </button>

        <p class="link"><a href="/forgot-password">Mot de passe oublié ?</a></p>
        <p class="link">Pas encore de compte ? <a href="/register">S'inscrire comme candidat</a></p>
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
