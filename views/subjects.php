<?php /* Formulaire et liste des matières de l'utilisateur connecté. */ ?>
<section class="page-heading">
    <div><p class="eyebrow">VOTRE PROGRAMME</p><h1>Mes matières</h1><p class="muted">Ajoutez vos matières et définissez leur importance pour vos révisions.</p></div>
</section>
<?php if (!empty($error)): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
<!-- Les formulaires d'ajout/modification et la liste utilisent les matières déjà filtrées par propriétaire. -->
<div class="content-grid">
    <section class="panel form-panel">
        <!-- Le formulaire est prérempli lorsque le contrôleur a trouvé une matière à modifier. -->
        <div class="panel-heading"><div><p class="eyebrow"><?= $editSubject ? 'MISE À JOUR' : 'NOUVELLE MATIÈRE' ?></p><h2><?= $editSubject ? 'Modifier la matière' : 'Ajouter une matière' ?></h2></div></div>
        <form method="post" class="form-stack" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="save">
            <!-- L'identifiant caché permet au contrôleur de distinguer modification et création. -->
            <?php if ($editSubject): ?><input type="hidden" name="id" value="<?= (int) $editSubject['id'] ?>"><?php endif; ?>
            <label>Nom de la matière<input name="name" maxlength="100" required placeholder="Ex. Mathématiques" value="<?= e($editSubject['name'] ?? '') ?>"></label>
            <label>Coefficient<input name="coefficient" type="number" min="0.1" max="20" step="0.1" required value="<?= e(isset($editSubject['coefficient']) ? (string) $editSubject['coefficient'] : '1') ?>"></label>
            <label>Difficulté <span class="label-hint">de 1 (facile) à 5 (difficile)</span><input name="difficulty" type="number" min="1" max="5" step="1" required value="<?= e(isset($editSubject['difficulty']) ? (string) $editSubject['difficulty'] : '3') ?>"></label>
            <div class="priority-preview" id="priority-preview">Score de priorité estimé : <strong>—</strong><small>Le calcul exact tient aussi compte de la date d’examen.</small></div>
            <div class="form-actions"><button class="button button-primary" type="submit"><?= $editSubject ? 'Enregistrer' : 'Ajouter la matière' ?></button><?php if ($editSubject): ?><a class="button button-quiet" href="subjects.php">Annuler</a><?php endif; ?></div>
        </form>
    </section>
    <section class="panel table-panel">
        <!-- La liste propose les actions de modification et de suppression sur chaque matière. -->
        <div class="panel-heading"><div><p class="eyebrow">VOTRE LISTE</p><h2>Matières enregistrées <span class="count-badge"><?= count($subjects) ?></span></h2></div></div>
        <?php if ($subjects): ?>
            <!-- Les colonnes décrivent les matières et les actions disponibles pour chacune. -->
            <div class="table-wrap"><table><thead><tr><th>Matière</th><th>Coef.</th><th>Difficulté</th><th>Examen</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($subjects as $subject): ?><tr>
                    <td><strong><?= e($subject['name']) ?></strong></td><td><?= e((string) $subject['coefficient']) ?></td><td><?= (int) $subject['difficulty'] ?>/5</td>
                    <td><?= $subject['exam_date'] ? e((new DateTimeImmutable($subject['exam_date']))->format('d/m/Y')) : '<span class="muted">À définir</span>' ?></td>
                    <td class="action-cell"><a class="text-action" href="subjects.php?edit=<?= (int) $subject['id'] ?>">Modifier</a>
                        <form method="post" data-confirm="Supprimer cette matière, son examen et ses heures planifiées ?" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $subject['id'] ?>"><button class="text-action danger-text" type="submit">Supprimer</button></form></td>
                </tr><?php endforeach; ?>
            </tbody></table></div>
        <?php else: ?><div class="empty-state compact"><strong>Aucune matière pour le moment</strong><p>Utilisez le formulaire pour commencer.</p></div><?php endif; ?>
    </section>
</div>
