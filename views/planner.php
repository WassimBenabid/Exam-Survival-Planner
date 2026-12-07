<?php /* Planning généré et interface de répartition des prochaines séances. */ ?>
<section class="page-heading"><div><p class="eyebrow">TON ORGANISATION</p><h1>Mon planning</h1><p class="muted">Tes séances de révision, adaptées à tes échéances et disponibilités.</p></div><a class="button button-quiet" href="availability.php">Modifier mes disponibilités</a></section>
<!-- Le bouton génère les données via fetch; JavaScript met à jour la liste sans recharger la page. -->
<section class="dashboard-grid">
    <article class="panel planner-panel">
        <div class="panel-heading"><div><p class="eyebrow">GÉNÉRATION AUTOMATIQUE</p><h2>30 prochains jours</h2></div><span class="pill">Priorités personnalisées</span></div>
        <p class="muted">Le calcul prend en compte la difficulté, le coefficient et le nombre de jours avant chaque examen.</p>
        <button class="button button-primary" type="button" id="generate-plan"><span class="button-icon">✦</span> Générer mon planning</button>
        <div id="planner-feedback" class="form-feedback" aria-live="polite"></div>
        <div id="schedule-results">
            <!-- Affiche les séances sauvegardées ou un message si le planning est vide. -->
            <?php if ($plan): ?><div class="schedule-list">
                <!-- Le contrôleur ne fournit que les séances prévues à partir d'aujourd'hui. -->
                <?php foreach ($plan as $entry): ?>
                <div class="schedule-row"><span class="schedule-date"><?= e((new DateTimeImmutable($entry['study_date']))->format('d/m')) ?></span><strong><?= e($entry['subject_name']) ?></strong><span class="schedule-hours"><?= e((string) $entry['hours']) ?> h</span></div>
            <?php endforeach; ?></div><?php else: ?>
                <div class="empty-state"><span class="empty-icon">✦</span><strong>Aucune séance planifiée</strong><p>Ajoute tes matières, examens et disponibilités avant de générer un planning.</p><a href="subjects.php">Configurer mes matières →</a></div>
            <?php endif; ?>
        </div>
    </article>
    <article class="panel chart-panel"><div class="panel-heading"><div><p class="eyebrow">RÉPARTITION</p><h2>Heures par matière</h2></div></div>
        <!-- L'état vide disparaît lorsque le graphique a des données. -->
        <div id="chart-empty" class="chart-empty" <?= $chartTotals ? 'hidden' : '' ?>>Le graphique sera disponible après la génération d’un planning.</div>
        <?php require __DIR__ . '/chart.php'; ?>
    </article>
</section>
