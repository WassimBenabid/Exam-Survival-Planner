<?php /* Formulaire de saisie des heures de révision disponibles chaque jour. */ ?>
<section class="page-heading"><div><p class="eyebrow">À VOTRE RYTHME</p><h1>Mes disponibilités</h1><p class="muted">Indiquez le nombre d’heures que vous pouvez consacrer aux révisions chaque jour.</p></div></section>
<?php if (!empty($error)): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
<!-- Les heures sont saisies par jour et le total hebdomadaire est mis à jour en JavaScript. -->
<section class="panel availability-panel">
    <div class="panel-heading"><div><p class="eyebrow">HEURES PAR JOUR</p><h2>Votre semaine type</h2></div><span class="pill">Maximum 12 h / jour</span></div>
    <form method="post" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="availability-grid">
            <!-- Chaque jour est rendu depuis la liste centralisée des jours de la semaine. -->
            <?php foreach (Availability::DAYS as $day => $label): ?>
            <label class="availability-day"><span><?= e($label) ?></span><span class="availability-control"><input type="number" name="hours[<?= e($day) ?>]" min="0" max="12" step="1" value="<?= (int) ($availability[$day] ?? 0) ?>" required><small>heures</small></span></label>
            <?php endforeach; ?>
        </div>
        <!-- JavaScript recalcule ce total à chaque modification d'un champ. -->
        <div class="availability-summary"><span>Total hebdomadaire disponible</span><strong id="weekly-total">0 h</strong></div>
        <button class="button button-primary" type="submit">Enregistrer mes disponibilités</button>
    </form>
</section>
