<?php /* Présentation commune des formulaires d'inscription et de connexion. */ ?>
<!doctype html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($pageTitle) ?> · Exam Survival Planner</title><link rel="stylesheet" href="assets/css/style.css"><script src="assets/js/app.js" defer></script></head>
<body class="auth-body">
<main class="auth-shell">
    <section class="auth-promo"><a class="brand brand-light" href="index.php"><span class="brand-mark">E</span><span>Exam <strong>Survival</strong><small>PLANNER</small></span></a>
        <div class="promo-copy"><span class="promo-tag">TON ALLIÉ POUR LES EXAMS</span><h1>Moins de stress.<br><em>Plus de maîtrise.</em></h1><p>Organise tes révisions intelligemment et consacre ton énergie à ce qui compte.</p>
        <div class="promo-points"><span>✓ Un planning adapté à tes disponibilités</span><span>✓ Les bonnes priorités au bon moment</span><span>✓ Une vue claire de ta progression</span></div></div>
        <div class="promo-footer">FAIS DE LA PLACE À LA RÉUSSITE.</div>
    </section>
    <section class="auth-main"><div class="auth-form-wrap">
        <p class="eyebrow"><?= $page === 'register' ? 'COMMENCE DÈS AUJOURD’HUI' : 'CONTENT DE TE REVOIR' ?></p><h2><?= $page === 'register' ? 'Créer mon compte' : 'Se connecter' ?></h2><p class="muted"><?= $page === 'register' ? 'Quelques infos et tu es prêt·e.' : 'Connecte-toi pour retrouver ton planning.' ?></p>
        <!-- Affiche les erreurs de validation renvoyées par le contrôleur. -->
        <?php if ($errors): ?><div class="notice notice-error"><?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?></div><?php endif; ?>
        <!-- Le formulaire est commun; les champs du nom et de confirmation apparaissent uniquement à l'inscription. -->
        <form method="post" class="form-stack auth-form" data-validate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <!-- Le nom est demandé uniquement lors de la création d'un compte. -->
            <?php if ($page === 'register'): ?><label>Nom complet<input type="text" name="fullname" maxlength="100" required autocomplete="name" value="<?= e($_POST['fullname'] ?? '') ?>"></label><?php endif; ?>
            <label>Adresse e-mail<input type="email" name="email" maxlength="190" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
            <label>Mot de passe<input type="password" name="password" minlength="<?= $page === 'register' ? '8' : '1' ?>" required autocomplete="<?= $page === 'register' ? 'new-password' : 'current-password' ?>"><span class="field-help"><?= $page === 'register' ? '8 caractères minimum' : '' ?></span></label>
            <!-- La confirmation évite les erreurs de saisie pendant l'inscription. -->
            <?php if ($page === 'register'): ?><label>Confirmer le mot de passe<input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password" data-match="password"></label><?php endif; ?>
            <button type="submit" class="button button-primary button-wide"><?= $page === 'register' ? 'Créer mon compte' : 'Me connecter' ?> <span>→</span></button>
        </form>
        <!-- Propose le lien vers l'autre parcours d'authentification. -->
        <p class="auth-switch"><?= $page === 'register' ? 'Déjà inscrit·e ?' : 'Pas encore de compte ?' ?> <a href="<?= $page === 'register' ? 'login.php' : 'register.php' ?>"><?= $page === 'register' ? 'Se connecter' : 'Créer un compte' ?></a></p>
    </div><div class="auth-bottom">EXAM SURVIVAL PLANNER <span>·</span> TON SEMESTRE, EN MAIN.</div></section>
</main>
</body>
</html>
