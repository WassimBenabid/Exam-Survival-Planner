<?php
// Consomme le message temporaire pour qu'il ne réapparaisse pas à la prochaine requête.
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> · Exam Survival Planner</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body class="app-body">
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="index.php">
            <span class="brand-mark">E</span>
            <span>Exam <strong>Survival</strong><small>PLANNER</small></span>
        </a>
        <div class="sidebar-label">ESPACE ÉTUDIANT</div>
        <!-- Liens vers les sections privées; la page active reçoit une classe CSS dédiée. -->
        <nav class="main-nav" aria-label="Navigation principale">
            <a href="dashboard.php" class="<?= $page === 'dashboard' ? 'active' : '' ?>"><span>▦</span> Tableau de bord</a>
            <a href="subjects.php" class="<?= $page === 'subjects' ? 'active' : '' ?>"><span>▤</span> Mes matières</a>
            <a href="exams.php" class="<?= $page === 'exams' ? 'active' : '' ?>"><span>▣</span> Mes examens</a>
            <a href="availability.php" class="<?= $page === 'availability' ? 'active' : '' ?>"><span>◷</span> Disponibilités</a>
            <a href="planner.php" class="<?= $page === 'planner' ? 'active' : '' ?>"><span>✦</span> Mon planning</a>
            <a href="statistics.php" class="<?= $page === 'statistics' ? 'active' : '' ?>"><span>▥</span> Statistiques</a>
            <a href="account.php" class="<?= $page === 'account' ? 'active' : '' ?>"><span>⚙</span> Mon compte</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="help-card"><strong>Un pas à la fois.</strong><p>Un planning clair transforme le stress en progrès.</p></div>
            <form method="post" action="logout.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button class="nav-logout" type="submit"><span>↪</span> Déconnexion</button>
            </form>
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div class="mobile-brand">Exam <strong>Survival</strong></div>
            <div class="topbar-spacer"></div>
            <div class="user-chip"><span class="avatar"><?= e(mb_strtoupper(mb_substr($user['fullname'], 0, 1))) ?></span><span><?= e($user['fullname']) ?></span></div>
        </header>
        <div class="page-content">
            <!-- Le message flash et la vue choisie par le routeur partagent cette zone de contenu. -->
            <!-- Un message est affiché seulement lorsqu'une action vient d'en définir un. -->
            <?php if ($flash): ?>
                <div class="notice notice-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
            <?php endif; ?>
            <!-- Le routeur choisit le fichier de vue correspondant à la page demandée. -->
            <?php require $viewContent; ?>
        </div>
        <footer class="footer">Exam Survival Planner <span>·</span> Organise tes révisions, sereinement.</footer>
    </main>
</div>
</body>
</html>
