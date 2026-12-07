<?php /* Indicateurs et visualisations de progression pour l'utilisateur. */ ?>
<section class="page-heading"><div><p class="eyebrow">SUIVI DE TES RÉVISIONS</p><h1>Statistiques</h1><p class="muted">Visualise la répartition des heures planifiées et les prochaines priorités.</p></div><a class="button button-primary" href="planner.php">Voir mon planning <span>→</span></a></section>
<!-- Les totaux et la matière prioritaire sont préparés par le routeur avant inclusion de cette vue. -->
<section class="stats-grid stats-grid-three">
    <article class="stat-card"><div class="stat-icon icon-blue">◷</div><div class="stat-label">Heures à venir</div><div class="stat-value"><?= e(number_format($chartHours, 0, ',', ' ')) ?><small> h</small></div><div class="stat-note">sur tes séances planifiées</div></article>
    <article class="stat-card"><div class="stat-icon icon-purple">↗</div><div class="stat-label">Matières planifiées</div><div class="stat-value"><?= count($chartTotals) ?></div><div class="stat-note">avec au moins une séance</div></article>
    <article class="stat-card"><div class="stat-icon icon-orange">✦</div><div class="stat-label">Priorité la plus élevée</div><div class="stat-value stat-value-small"><?= $topPriority ? e($topPriority['name']) : '—' ?></div><div class="stat-note"><?= $topPriority ? e(number_format($topPriority['priority'], 1, ',', ' ')) . ' points · examen dans ' . (int) $topPriority['days_until_exam'] . ' j' : 'Ajoute des examens pour calculer tes priorités.' ?></div></article>
</section>
<section class="panel chart-panel statistics-chart"><div class="panel-heading"><div><p class="eyebrow">TEMPS DE RÉVISION</p><h2>Répartition par matière</h2></div></div><p class="muted">Pourcentage du total d’heures programmées à venir.</p>
    <!-- Informe l'utilisateur avant la génération de son premier planning. -->
    <div id="chart-empty" class="chart-empty" <?= $chartTotals ? 'hidden' : '' ?>>Génère ton planning pour afficher les statistiques de révision.</div>
    <?php require __DIR__ . '/chart.php'; ?>
</section>
<!-- Le détail de priorité n'est présent que si une matière a un examen futur. -->
<?php if ($topPriority): ?><section class="panel priority-insight"><span class="insight-icon">✦</span><div><p class="eyebrow">MATIÈRE À SURVEILLER</p><h2><?= e($topPriority['name']) ?></h2><p class="muted">Difficulté <?= (int) $topPriority['difficulty'] ?>/5 · Coefficient <?= e((string) $topPriority['coefficient']) ?> · Examen le <?= e((new DateTimeImmutable($topPriority['exam_date']))->format('d/m/Y')) ?></p></div><a class="button button-quiet" href="exams.php">Voir mes examens</a></section><?php endif; ?>
