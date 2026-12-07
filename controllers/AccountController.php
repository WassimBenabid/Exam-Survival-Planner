<?php
declare(strict_types=1);

final class AccountController
{
    public function __construct(private PDO $db) {}

    // Affiche les informations du compte et traite leur mise à jour.
    public function index(): void
    {
        $userId = require_auth();
        $userModel = new User($this->db);
        $account = $userModel->findForAccountUpdate($userId);

        // Si le compte a disparu depuis la création de la session, déconnecte l'utilisateur.
        if ($account === null) {
            $_SESSION = [];
            session_destroy();
            redirect('login');
        }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Le jeton CSRF et le mot de passe actuel protègent cette modification sensible.
            verify_csrf();

            $fullname = trim(post_string('fullname'));
            $email = strtolower(trim(post_string('email')));
            $currentPassword = post_string('current_password');
            $newPassword = post_string('new_password');
            $passwordConfirmation = post_string('password_confirmation');
            $passwordChangeRequested = $newPassword !== '' || $passwordConfirmation !== '';

            // Valide les coordonnées, le mot de passe actuel et le nouveau mot de passe éventuel.
            if ($fullname === '' || mb_strlen($fullname) > 100) {
                $errors[] = 'Le nom complet est obligatoire (100 caractères maximum).';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
                $errors[] = 'Veuillez saisir une adresse e-mail valide.';
            }
            if (!password_verify($currentPassword, $account['password'])) {
                $errors[] = 'Le mot de passe actuel est incorrect.';
            }
            if ($passwordChangeRequested && strlen($newPassword) < 8) {
                $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            }
            if ($passwordChangeRequested && !hash_equals($newPassword, $passwordConfirmation)) {
                $errors[] = 'La confirmation du nouveau mot de passe ne correspond pas.';
            }
            if (!$errors && $userModel->emailInUseByAnotherUser($email, $userId)) {
                $errors[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }

            // La base n'est mise à jour qu'après validation de tous les champs.
            if (!$errors) {
                try {
                    // N'envoie un nouveau mot de passe au modèle que si l'utilisateur en a fourni un.
                    $userModel->updateAccount(
                        $userId,
                        $fullname,
                        $email,
                        $passwordChangeRequested ? $newPassword : null
                    );
                    if ($passwordChangeRequested) {
                        session_regenerate_id(true);
                    }
                    set_flash('success', 'Les informations de votre compte ont été mises à jour.');
                    redirect('account');
                } catch (PDOException $exception) {
                    // La contrainte UNIQUE protège aussi contre une modification concurrente de l'adresse.
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    $errors[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
                }
            }

            // Réaffiche les coordonnées reçues pour faciliter la correction du formulaire.
            $account['fullname'] = $fullname;
            $account['email'] = $email;
        }

        $page = 'account';
        $pageTitle = 'Mon compte';
        $viewContent = __DIR__ . '/../views/account.php';
        $user = ['fullname' => $account['fullname'], 'email' => $account['email']];
        // Utilise la mise en page partagée pour afficher le formulaire et les erreurs éventuelles.
        require __DIR__ . '/../views/layout.php';
    }
}
