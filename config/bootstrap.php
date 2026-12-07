<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

// Configure des cookies de session protégés avant de démarrer la session.
ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/Exam.php';
require_once __DIR__ . '/../models/Availability.php';
require_once __DIR__ . '/../models/StudyPlan.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AccountController.php';
require_once __DIR__ . '/../controllers/SubjectController.php';
require_once __DIR__ . '/../controllers/ExamController.php';
require_once __DIR__ . '/../controllers/PlannerController.php';

// Fonctions partagées pour l'échappement HTML, la validation des requêtes et les redirections.
// Encode les caractères spéciaux afin qu'une valeur ne soit pas interprétée comme du HTML.
function e(mixed $value): string
{
    if (!is_scalar($value)) {
        return '';
    }
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Retourne une valeur POST sous forme de chaîne, ou une chaîne vide pour tout autre type.
function post_string(string $key): string
{
    $value = $_POST[$key] ?? null;
    return is_string($value) ? $value : '';
}

// Valide une valeur POST entière et signale les valeurs invalides avec null.
function post_int(string $key): ?int
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT);
    return $value === false ? null : $value;
}

function csrf_token(): string
{
    // Le même jeton est utilisé par les formulaires et les requêtes asynchrones de la session.
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    // Refuse la requête si le jeton reçu ne correspond pas à celui conservé en session.
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Votre session a expiré. Rechargez la page et réessayez.']);
            exit;
        }
        exit('Votre session a expiré. Rechargez la page et réessayez.');
    }
}

function current_user_id(): ?int
{
    // L'identifiant de session est converti en entier avant d'être transmis aux modèles.
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

// Redirige les visiteurs anonymes avant l'accès aux données privées.
function require_auth(): int
{
    $userId = current_user_id();
    // Les contrôleurs appellent cette fonction avant de servir toute page privée.
    if ($userId === null) {
        header('Location: login.php');
        exit;
    }
    return $userId;
}

function redirect(string $page): void
{
    // Les destinations sont choisies dans cette liste pour limiter les redirections locales.
    $routes = [
        'dashboard' => 'dashboard.php',
        'subjects' => 'subjects.php',
        'exams' => 'exams.php',
        'availability' => 'availability.php',
        'planner' => 'planner.php',
        'statistics' => 'statistics.php',
        'account' => 'account.php',
        'login' => 'login.php',
        'register' => 'register.php',
        'home' => 'index.php',
    ];
    header('Location: ' . ($routes[$page] ?? 'index.php'));
    exit;
}

function set_flash(string $type, string $message): void
{
    // Le layout consomme ce message après la redirection suivant une action.
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
