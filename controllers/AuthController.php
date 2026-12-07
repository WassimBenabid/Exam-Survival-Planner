<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private PDO $db) {}

    // Gère les formulaires publics d'inscription et de connexion.
    public function show(string $page): void
    {
        // Déjà connecté : évite de montrer un formulaire public inutile.
        if (current_user_id() !== null) {
            redirect('dashboard');
        }
        $errors = [];
        // Les actions d'inscription et de connexion ne sont traitées qu'après une soumission POST.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $fullname = trim(post_string('fullname'));
            $email = strtolower(trim(post_string('email')));
            $password = post_string('password');
            $passwordConfirmation = post_string('password_confirmation');
            $userModel = new User($this->db);

            if ($page === 'register') {
                // Vérifie toutes les données d'inscription avant de créer le compte.
                if ($fullname === '' || mb_strlen($fullname) > 100) {
                    $errors[] = 'Le nom complet est obligatoire (100 caractères maximum).';
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
                    $errors[] = 'Veuillez saisir une adresse e-mail valide.';
                }
                if (strlen($password) < 8) {
                    $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
                }
                if (!hash_equals($password, $passwordConfirmation)) {
                    $errors[] = 'La confirmation du mot de passe ne correspond pas.';
                }
                if (!$errors && $userModel->findByEmail($email)) {
                    $errors[] = 'Cette adresse e-mail est déjà utilisée.';
                }
                if (!$errors) {
                    // Les erreurs PDO non liées à l'adresse e-mail sont propagées au lieu d'être masquées.
                    try {
                        // Ouvre une session authentifiée après la création du nouveau compte.
                        $id = $userModel->create($fullname, $email, $password);
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $id;
                        set_flash('success', 'Votre compte a été créé. Bienvenue !');
                        redirect('dashboard');
                    } catch (PDOException $exception) {
                        // Une adresse peut avoir été ajoutée entre la vérification et l'insertion.
                        if ($exception->getCode() === '23000') {
                            $errors[] = 'Cette adresse e-mail est déjà utilisée.';
                        } else {
                            throw $exception;
                        }
                    }
                }
            } else {
                // Ne révèle pas si l'adresse ou le mot de passe est incorrect.
                $user = $userModel->findByEmail($email);
                // La session est renouvelée après une authentification réussie.
                if ($user && password_verify($password, $user['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int) $user['id'];
                    set_flash('success', 'Ravi de vous revoir !');
                    redirect('dashboard');
                }
                $errors[] = 'Adresse e-mail ou mot de passe incorrect.';
            }
        }

        $pageTitle = $page === 'register' ? 'Créer un compte' : 'Connexion';
        require __DIR__ . '/../views/auth.php';
    }

    public function logout(): void
    {
        // Valide la requête puis invalide la session et son cookie de navigateur.
        verify_csrf();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect('login');
        exit;
    }
}
