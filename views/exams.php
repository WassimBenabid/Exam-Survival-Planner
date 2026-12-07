<section class="page-heading"><div><p class="eyebrow">DATES IMPORTANTES</p><h1>Mes examens</h1><p class="muted">Enregistrez une date d’examen pour chacune de vos matières.</p></div></section>
<?php if (!empty($error)): ?><div class="notice notice-error"><?= e($error) ?></div><?php endif; ?>
<div class="content-grid">
    <!-- Le formulaire convertit la saisie JJ/MM/AAAA côté serveur avant l'enregistrement. -->
    <section class="panel form-panel">
        <div class="panel-heading"><div><p class="eyebrow"><?= $editExam ? 'MISE À JOUR' : 'NOUVEL EXAMEN' ?></p><h2><?= $editExam ? 'Modifier la date' : 'Ajouter un examen' ?></h2></div></div>
        <!-- Impossible d'associer un examen tant qu'aucune matière n'est créée. -->
        <?php if (!$subjects): ?><div class="empty-state compact"><p>Ajoutez d’abord une matière.</p><a href="subjects.php">Gérer mes matières →</a></div>
        <?php else: ?><form method="post" class="form-stack" data-validate>
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="save">
            <!-- L'identifiant caché n'existe que lors de la modification d'un examen. -->
            <?php if ($editExam): ?><input type="hidden" name="id" value="<?= (int) $editExam['id'] ?>"><?php endif; ?>
            <!-- Les détails de priorité sont fournis au navigateur pour son aperçu immédiat. -->
            <label>Matière<select name="subject_id" id="exam-subject" required><option value="">Choisir une matière</option><?php foreach ($subjects as $subject): ?><option value="<?= (int) $subject['id'] ?>" data-difficulty="<?= (int) $subject['difficulty'] ?>" data-coefficient="<?= e((string) $subject['coefficient']) ?>" <?= (int) ($editExam['subject_id'] ?? 0) === (int) $subject['id'] ? 'selected' : '' ?>><?= e($subject['name']) ?></option><?php endforeach; ?></select></label>
            <label>Date de l’examen<input type="text" name="exam_date" inputmode="numeric" placeholder="DD/MM/YYYY" pattern="(0[1-9]|[12][0-9]|3[01])/(0[1-9]|1[0-2])/[0-9]{4}" maxlength="10" value="<?= e($_POST['exam_date'] ?? ($editExam ? (new DateTimeImmutable($editExam['exam_date']))->format('d/m/Y') : '')) ?>" required></label>
            <div class="priority-preview" id="exam-priority-preview"><span>Score de priorité estimé</span><strong>—</strong><small>La date de l’examen ajuste le score selon l’urgence.</small></div>
            <div class="form-actions"><button class="button button-primary" type="submit"><?= $editExam ? 'Enregistrer' : 'Ajouter l’examen' ?></button><?php if ($editExam): ?><a class="button button-quiet" href="exams.php">Annuler</a><?php endif; ?></div>
        </form><?php endif; ?>
    </section>
    <!-- La liste reformate les dates SQL en JJ/MM/AAAA pour leur affichage. -->
    <section class="panel table-panel">
        <div class="panel-heading"><div><p class="eyebrow">CALENDRIER</p><h2>Examens à venir <span class="count-badge"><?= count($exams) ?></span></h2></div></div>
        <!-- Le tableau est remplacé par un état vide lorsqu'aucun examen n'existe. -->
        <?php if ($exams): ?><div class="table-wrap"><table><thead><tr><th>Matière</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            <!-- Chaque ligne inclut les actions permises pour cet examen du compte. -->
            <?php foreach ($exams as $exam): ?><tr><td><strong><?= e($exam['subject_name']) ?></strong></td><td><?= e((new DateTimeImmutable($exam['exam_date']))->format('d/m/Y')) ?></td><td class="action-cell"><a class="text-action" href="exams.php?edit=<?= (int) $exam['id'] ?>">Modifier</a>
                <form method="post" data-confirm="Supprimer cet examen ?" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $exam['id'] ?>"><button class="text-action danger-text" type="submit">Supprimer</button></form></td></tr><?php endforeach; ?>
        </tbody></table></div><?php else: ?><div class="empty-state compact"><strong>Aucun examen enregistré</strong><p>Ajoutez les prochaines échéances pour construire votre planning.</p></div><?php endif; ?>
    </section>
</div>
