<?php
declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

$db = Database::connection();
$requestedPage = $_GET['page'] ?? 'home';
$page = is_string($requestedPage) ? $requestedPage : 'home';

// La génération du planning répond en JSON et ne doit pas passer par le rendu HTML.
if (($_GET['action'] ?? '') === 'generate') {
    (new PlannerController($db))->generate();
}

if ($page === 'logout') {
    // La déconnexion suit son propre contrôleur pour valider CSRF et fermer la session.
    (new AuthController($db))->logout();
}
if ($page === 'login' || $page === 'register') {
    // Les formulaires publics sont servis avant toute exigence d'authentification.
    (new AuthController($db))->show($page);
    exit;
}

if ($page === 'home') {
    // La page d'accueil reste publique, mais affiche le compte si une session est active.
    $userId = current_user_id();
    $user = $userId !== null ? (new User($db))->find($userId) : null;
    require __DIR__ . '/views/home.php';
    exit;
}

$userId = require_auth();
$user = (new User($db))->find($userId);
// Une session dont l'utilisateur n'existe plus doit être invalidée.
if ($user === null) {
    $_SESSION = [];
    session_destroy();
    redirect('login');
    exit;
}

// Route chaque page privée vers son contrôleur ou vers les données de sa vue.
switch ($page) {
    case 'subjects':
        // Chaque page métier délègue ses actions à son contrôleur dédié.
        (new SubjectController($db))->index();
        break;
    case 'exams':
        (new ExamController($db))->index();
        break;
    case 'availability':
        (new PlannerController($db))->availability();
        break;
    case 'planner':
        (new PlannerController($db))->index();
        break;
    case 'dashboard':
        // Rassemble les indicateurs et les heures à venir pour le tableau de bord.
        $subjectCount = (new Subject($db))->countForUser($userId);
        $examModel = new Exam($db);
        $examCount = $examModel->countForUser($userId);
        $nextExam = $examModel->nextForUser($userId);
        $plannedHours = (new StudyPlan($db))->totalHours($userId);
        $plan = (new StudyPlan($db))->upcomingForUser($userId, 30);
        $chartRows = (new StudyPlan($db))->upcomingTotals($userId);
        $chartTotals = [];
        $chartHours = array_sum(array_map(static fn(array $row): float => (float) $row['hours'], $chartRows));
        foreach ($chartRows as $row) {
            // Prépare une part en pourcentage pour chaque matière affichée dans le graphique.
            $chartTotals[$row['subject_name']] = [
                'hours' => (float) $row['hours'],
                'percentage' => round((float) $row['hours'] * 100 / max(1, $chartHours), 1),
            ];
        }
        $pageTitle = 'Tableau de bord';
        $viewContent = __DIR__ . '/views/dashboard.php';
        require __DIR__ . '/views/layout.php';
        break;
    case 'statistics':
        // Calcule les totaux et classe les matières par priorité d'examen.
        $studyPlan = new StudyPlan($db);
        $chartRows = $studyPlan->upcomingTotals($userId);
        $chartHours = array_sum(array_map(static fn(array $row): float => (float) $row['hours'], $chartRows));
        $chartTotals = [];
        foreach ($chartRows as $row) {
            // Calcule les pourcentages des heures à venir pour le graphique de statistiques.
            $chartTotals[$row['subject_name']] = [
                'hours' => (float) $row['hours'],
                'percentage' => round((float) $row['hours'] * 100 / max(1, $chartHours), 1),
            ];
        }
        $prioritySubjects = (new Subject($db))->planningData($userId);
        $today = new DateTimeImmutable('today');
        // Le score combine les critères de priorité avec le nombre de jours restant avant l'examen.
        foreach ($prioritySubjects as &$subject) {
            $exam = new DateTimeImmutable($subject['exam_date']);
            $daysUntilExam = (int) $today->diff($exam)->format('%r%a');
            $subject['days_until_exam'] = $daysUntilExam;
            $subject['priority'] = ((int) $subject['difficulty'] * 4)
                + ((float) $subject['coefficient'] * 3)
                + (30 - $daysUntilExam);
        }
        unset($subject);
        usort($prioritySubjects, static fn(array $a, array $b): int => $b['priority'] <=> $a['priority']);
        $topPriority = $prioritySubjects[0] ?? null;
        $pageTitle = 'Statistiques';
        $viewContent = __DIR__ . '/views/statistics.php';
        require __DIR__ . '/views/layout.php';
        break;
    case 'account':
        (new AccountController($db))->index();
        break;
    default:
        http_response_code(404);
        $pageTitle = 'Page introuvable';
        $viewContent = __DIR__ . '/views/not-found.php';
        require __DIR__ . '/views/layout.php';
}
