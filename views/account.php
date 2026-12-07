<?php /* Formulaire de modification des coordonnées et de sécurité du compte. */ ?>
<section class="panel account-panel">
    <div class="panel-heading">
        <div>
            <p class="eyebrow">INFORMATIONS PERSONNELLES</p>
            <h2>Modifier mon compte</h2>
        </div>
    </div>
    <p class="muted">Mettez à jour votre nom et votre adresse e-mail. Pour changer le mot de passe, saisissez-en un nouveau ci-dessous.</p>

    <!-- Les erreurs sont affichées seulement après un envoi invalide. -->
    <?php if ($errors): ?>
        <div class="notice notice-error" role="alert">
            <!-- Une erreur par ligne aide l'utilisateur à corriger le formulaire. -->
            <?php foreach ($errors as $error): ?>
                <div><?= e($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form-stack account-form" data-validate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <label>Nom complet
            <input type="text" name="fullname" maxlength="100" required autocomplete="name" value="<?= e($account['fullname']) ?>">
        </label>

        <label>Adresse e-mail
            <input type="email" name="email" maxlength="190" required autocomplete="email" value="<?= e($account['email']) ?>">
        </label>

        <!-- Les champs du nouveau mot de passe restent facultatifs; le mot de passe actuel est vérifié côté serveur. -->
        <div class="account-password-heading">
            <h2>Sécurité du compte</h2>
            <p class="muted">Le mot de passe actuel est requis pour enregistrer toute modification.</p>
        </div>

        <label>Mot de passe actuel
            <input type="password" name="current_password" required autocomplete="current-password">
        </label>

        <label>Nouveau mot de passe <span class="label-hint">(facultatif, 8 caractères minimum)</span>
            <input type="password" name="new_password" minlength="8" autocomplete="new-password">
        </label>

        <label>Confirmer le nouveau mot de passe
            <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" data-match="new_password">
        </label>

        <div class="form-actions">
            <button type="submit" class="button button-primary">Enregistrer les modifications</button>
        </div>
    </form>
</section>
