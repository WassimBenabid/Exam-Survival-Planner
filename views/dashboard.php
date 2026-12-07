<?php /* Résumé personnalisé des prochaines révisions et indicateurs du compte. */ ?>
<section class="page-heading">
    <div><p class="eyebrow">VOTRE ESPACE</p><h1>Bonjour <?= e(explode(' ', trim($user['fullname']))[0]) ?> <span class="wave">👋</span></h1>
    <p class="muted">Prêt·e à faire avancer vos révisions ?</p></div>
    <a class="button button-primary" href="availability.php">Gérer mes disponibilités <span>→</span></a>
</section>
<!-- Les indicateurs ci-dessous sont calculés pour le compte connecté par index.php. -->

<section class="stats-grid" aria-label="Statistiques">
    <article class="stat-card"><div class="stat-icon icon-blue">▤</div><div class="stat-label">Matières</div><div class="stat-value"><?= (int) $subjectCount ?></div><div class="stat-note">matières enregistrées</div></article>
    <article class="stat-card"><div class="stat-icon icon-purple">▣</div><div class="stat-label">Examens</div><div class="stat-value"><?= (int) $examCount ?></div><div class="stat-note">dates à anticiper</div></article>
    <article class="stat-card"><div class="stat-icon icon-orange">◷</div><div class="stat-label">Prochain examen</div>
        <div class="stat-value stat-value-small"><?= $nextExam ? e((new DateTimeImmutable($nextExam['exam_date']))->format('d/m/Y')) : '—' ?></div>
        <div class="stat-note"><?= $nextExam ? e($nextExam['subject_name']) : 'Aucun examen à venir' ?></div></article>
    <article class="stat-card"><div class="stat-icon icon-green">✓</div><div class="stat-label">Heures planifiées</div><div class="stat-value"><?= e(number_format($plannedHours, 0, ',', ' ')) ?><small> h</small></div><div class="stat-note">à partir d’aujourd’hui</div></article>
</section>

<section class="dashboard-grid">
    <article class="panel planner-panel">
        <div class="panel-heading"><div><p class="eyebrow">VOTRE ORGANISATION</p><h2>Planning de révision</h2></div><span class="pill">30 prochains jours</span></div>
        <p class="muted">Votre planning est réparti selon la difficulté, le coefficient et la proximité de chaque examen.</p>
        <button class="button button-primary" type="button" id="generate-plan"><span class="button-icon">✦</span> Générer mon planning</button>
        <div id="planner-feedback" class="form-feedback" aria-live="polite"></div>
        <div id="schedule-results">
            <!-- Affiche les séances existantes ou une invitation à configurer le planning. -->
            <?php if ($plan): ?>
                <div class="schedule-list">
                    <!-- Une ligne représente une séance pour une date et une matière. -->
                    <?php foreach ($plan as $entry): ?>
                        <div class="schedule-row"><span class="schedule-date"><?= e((new DateTimeImmutable($entry['study_date']))->format('d/m')) ?></span><strong><?= e($entry['subject_name']) ?></strong><span class="schedule-hours"><?= e((string) $entry['hours']) ?> h</span></div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state"><span class="empty-icon">✦</span><strong>Votre planning vous attend</strong><p>Ajoutez vos matières, vos examens et vos disponibilités, puis générez votre premier planning.</p><a href="subjects.php">Ajouter une matière <span>→</span></a></div>
            <?php endif; ?>
        </div>
    </article>
    <article class="panel chart-panel">
        <div class="panel-heading"><div><p class="eyebrow">VUE D’ENSEMBLE</p><h2>Répartition du temps</h2></div></div>
        <p class="muted">Part des heures attribuées à chaque matière.</p>
        <!-- Le message vide est masqué lorsqu'il existe des données à afficher. -->
        <div id="chart-empty" class="chart-empty" <?= $chartTotals ? 'hidden' : '' ?>>Le graphique apparaîtra après la génération de votre planning.</div>
        <?php require __DIR__ . '/chart.php'; ?>
    </article>
</section>
