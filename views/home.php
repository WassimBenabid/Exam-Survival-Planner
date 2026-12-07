<?php /* Page publique présentant l'application et ses principales fonctionnalités. */ ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Organisez vos révisions et préparez vos examens avec un planning adapté à vos priorités et disponibilités.">
    <title>Exam Survival Planner · Révise avec méthode</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="home-body">
<!-- Navigation publique avec un contenu différent selon l'état de connexion. -->
<header class="home-nav">
    <a class="brand" href="index.php"><span class="brand-mark">E</span><span>Exam <strong>Survival</strong><small>PLANNER</small></span></a>
    <nav aria-label="Navigation principale">
        <a href="#concept">Le concept</a><a href="#features">Fonctionnalités</a>
    </nav>
    <div class="home-actions">
        <!-- Les liens du menu changent selon que le visiteur possède déjà une session. -->
        <?php if ($user): ?>
            <a class="button button-quiet" href="dashboard.php">Mon tableau de bord</a>
        <?php else: ?>
            <a class="home-login" href="login.php">Connexion</a>
            <a class="button button-primary" href="register.php">Créer mon compte <span>→</span></a>
        <?php endif; ?>
    </div>
</header>
<main>
    <!-- Présente la promesse de l'application et un aperçu visuel du planning. -->
    <section class="home-hero">
        <div class="hero-copy">
            <span class="promo-tag">TON SEMESTRE, EN MAIN</span>
            <h1>Les examens approchent.<br><em>Tu as un plan.</em></h1>
            <p>Transforme tes échéances en étapes simples. Exam Survival Planner organise tes révisions selon tes matières, tes priorités et le temps dont tu disposes.</p>
            <div class="hero-actions"><a class="button button-primary button-large" href="<?= $user ? 'dashboard.php' : 'register.php' ?>"><?= $user ? 'Voir mon planning' : 'Planifier mes révisions' ?> <span>→</span></a><a class="hero-secondary" href="#concept">Découvrir le concept <span>↓</span></a></div>
            <div class="hero-trust"><span>✓ Gratuit pour commencer</span><span>✓ Adapté à ton rythme</span></div>
        </div>
        <div class="hero-visual" aria-label="<?= $user ? 'Exemple visuel de planning' : 'Connexion requise pour consulter un planning personnel' ?>">
            <?php if ($user): ?>
            <div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div>
            <div class="preview-card">
                <div class="preview-top"><div><span class="preview-kicker">EXEMPLE FICTIF</span><strong>Aperçu d'un planning</strong></div><span class="preview-spark">✦</span></div>
                <div class="preview-progress"><span></span></div><div class="preview-progress-label"><span>Progression</span><strong>68%</strong></div>
                <div class="preview-session"><span class="preview-day">LUN<br><strong>12</strong></span><span class="subject-dot dot-math"></span><span class="session-copy"><strong>Mathématiques</strong><small>Priorité élevée · examen dans 8 jours</small></span><b>2 h</b></div>
                <div class="preview-session"><span class="preview-day">MAR<br><strong>13</strong></span><span class="subject-dot dot-network"></span><span class="session-copy"><strong>Réseaux informatiques</strong><small>Révision des chapitres 3 et 4</small></span><b>1 h</b></div>
                <div class="preview-session"><span class="preview-day">MER<br><strong>14</strong></span><span class="subject-dot dot-java"></span><span class="session-copy"><strong>Programmation Java</strong><small>Exercices et préparation</small></span><b>2 h</b></div>
                <div class="preview-bottom"><span>✦ Données fictives, pas ton planning</span><a href="dashboard.php">Voir mon planning</a></div>
            </div>
            <div class="floating-note"><span>↗</span><div><strong>3 matières</strong><small>priorisées pour toi</small></div></div>
            <?php else: ?>
            <div class="preview-card private-preview">
                <div class="preview-top"><div><span class="preview-kicker">ESPACE PERSONNEL</span><strong>Ton planning reste privé</strong></div><span class="preview-spark">🔒</span></div>
                <p>Connecte-toi pour retrouver tes matières, tes examens et tes séances. Les données de ton compte ne sont affichées qu'après connexion.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="login.php">Connexion</a>
                    <a class="button button-quiet" href="register.php">Créer un compte</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    <!-- Explique les étapes nécessaires pour commencer à planifier ses révisions. -->
    <section class="home-concept" id="concept">
        <div class="section-intro"><p class="eyebrow">LE CONCEPT</p><h2>Un plan clair, plutôt que<br>la révision au dernier moment.</h2><p>Tu renseignes tes examens et ton temps disponible. L’outil met en avant les matières qui demandent le plus d’attention et répartit tes heures de révision.</p></div>
        <div class="concept-steps"><article><span>01</span><h3>Ajoute tes matières</h3><p>Renseigne difficulté, coefficient et date de chaque examen.</p></article><article><span>02</span><h3>Définis ton rythme</h3><p>Indique les heures que tu peux consacrer à tes révisions chaque jour.</p></article><article><span>03</span><h3>Suis ton planning</h3><p>Génère tes séances et visualise la répartition de ton effort.</p></article></div>
    </section>
    <!-- Résume les fonctions principales avant l'appel à l'inscription. -->
    <section class="home-features" id="features">
        <div class="section-intro centered"><p class="eyebrow">TOUT CE QU’IL TE FAUT</p><h2>Révise malin, garde le cap.</h2><p>Les bons outils pour transformer tes objectifs en habitudes concrètes.</p></div>
        <div class="feature-grid"><article class="feature-card"><span class="feature-icon icon-blue">◷</span><h3>Un planning réaliste</h3><p>Les séances respectent tes disponibilités sur toute la semaine.</p></article><article class="feature-card"><span class="feature-icon icon-purple">↗</span><h3>Les bonnes priorités</h3><p>Difficulté, coefficient et urgence guident la répartition du temps.</p></article><article class="feature-card"><span class="feature-icon icon-green">▥</span><h3>Une vue sur tes efforts</h3><p>Visualise simplement le temps prévu pour chaque matière.</p></article></div>
    </section>
    <!-- Oriente vers le tableau de bord si la session existe, sinon vers l'inscription. -->
    <section class="home-cta"><div><p class="eyebrow">LE PROCHAIN PAS EST LE PLUS SIMPLE</p><h2>Prêt·e à reprendre le contrôle ?</h2><p>Construis ton premier planning de révision en quelques minutes.</p></div><a class="button button-primary button-large" href="<?= $user ? 'dashboard.php' : 'register.php' ?>">Commencer maintenant <span>→</span></a></section>
</main>
<footer class="home-footer"><a class="brand" href="index.php"><span class="brand-mark">E</span><span>Exam <strong>Survival</strong><small>PLANNER</small></span></a><span>Fait pour t’aider à réussir, une séance à la fois.</span><span>© <?= date('Y') ?> Exam Survival Planner</span></footer>
</body>
</html>
