<?php
declare(strict_types=1);

final class PlannerController
{
    public function __construct(private PDO $db) {}

    // Rassemble les séances et totaux affichés sur la page du planning.
    public function index(): void
    {
        // Charge les séances futures et calcule les parts qui alimentent le graphique.
        $userId = require_auth();
        $user = (new User($this->db))->find($userId);
        $page = 'planner';
        $studyPlan = new StudyPlan($this->db);
        $plan = $studyPlan->upcomingForUser($userId, 30);
        $chartRows = $studyPlan->upcomingTotals($userId);
        $chartHours = array_sum(array_map(static fn(array $row): float => (float) $row['hours'], $chartRows));
        $chartTotals = [];
        foreach ($chartRows as $row) {
            $chartTotals[$row['subject_name']] = [
                'hours' => (float) $row['hours'],
                'percentage' => round((float) $row['hours'] * 100 / max(1, $chartHours), 1),
            ];
        }
        $pageTitle = 'Mon planning';
        $viewContent = __DIR__ . '/../views/planner.php';
        require __DIR__ . '/../views/layout.php';
    }

    public function availability(): void
    {
        // Vérifie les heures saisies pour chaque jour avant de les enregistrer.
        $userId = require_auth();
        $user = (new User($this->db))->find($userId);
        $page = 'availability';
        $model = new Availability($this->db);
        $error = '';
        // Reçoit les disponibilités envoyées par le formulaire de la semaine type.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $hours = [];
            $submittedHours = $_POST['hours'] ?? null;
            // Vérifie que le formulaire a bien fourni un tableau de jours.
            if (!is_array($submittedHours)) {
                $error = 'Veuillez saisir les disponibilités pour chaque jour.';
            }
            // Chaque jour est validé séparément pour empêcher les valeurs hors plage.
            foreach (Availability::DAYS as $day => $_label) {
                if ($error !== '') {
                    break;
                }
                $value = filter_var($submittedHours[$day] ?? null, FILTER_VALIDATE_INT);
                if ($value === false || $value < 0 || $value > 12) {
                    $error = 'Chaque disponibilité doit être comprise entre 0 et 12 heures.';
                    break;
                }
                $hours[$day] = $value;
            }
            if ($error === '') {
                // Enregistre seulement si toutes les journées ont passé la validation.
                $model->saveForUser($userId, $hours);
                set_flash('success', 'Vos disponibilités ont été enregistrées.');
                redirect('availability');
            }
        }
        $availability = $model->allForUser($userId);
        $pageTitle = 'Mes disponibilités';
        $viewContent = __DIR__ . '/../views/availability.php';
        require __DIR__ . '/../views/layout.php';
    }

    public function generate(): void
    {
        // Cette route est appelée en POST par fetch et renvoie exclusivement du JSON.
        header('Content-Type: application/json; charset=utf-8');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // Refuse les méthodes HTTP autres que POST pour cette action qui modifie le planning.
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée.']);
            exit;
        }
        $userId = current_user_id();
        if ($userId === null) {
            // Les requêtes asynchrones reçoivent une erreur JSON si la session a expiré.
            http_response_code(401);
            echo json_encode(['error' => 'Connectez-vous pour générer un planning.']);
            exit;
        }
        verify_csrf();
        $subjects = (new Subject($this->db))->planningData($userId);
        if ($subjects === []) {
            // Un planning nécessite au moins une matière ayant une date d'examen future.
            http_response_code(422);
            echo json_encode(['error' => 'Ajoutez au moins une matière avec un examen pour générer un planning.']);
            exit;
        }
        $availability = (new Availability($this->db))->allForUser($userId);
        if (array_sum($availability) === 0) {
            // Une semaine sans heures disponibles ne permet pas de générer de séances.
            http_response_code(422);
            echo json_encode(['error' => 'Définissez au moins une heure de disponibilité dans la semaine.']);
            exit;
        }

        $today = new DateTimeImmutable('today');
        $end = $today->modify('+29 days');
        $subjectsWithPriority = [];
        // Calcule l'urgence de chaque matière en combinant difficulté, coefficient et date d'examen.
        foreach ($subjects as $subject) {
            $exam = new DateTimeImmutable($subject['exam_date']);
            $daysUntilExam = (int) $today->diff($exam)->format('%r%a');
            $priority = ((int) $subject['difficulty'] * 4)
                + ((float) $subject['coefficient'] * 3)
                + (30 - $daysUntilExam);
            $subjectsWithPriority[] = [
                'id' => (int) $subject['id'],
                'name' => $subject['name'],
                'exam_date' => $subject['exam_date'],
                'priority' => $priority,
                'assigned' => 0,
            ];
        }
        $minimumPriority = min(array_column($subjectsWithPriority, 'priority'));
        // Décale toutes les priorités ensemble si nécessaire, sans changer leur classement relatif.
        $priorityOffset = $minimumPriority <= 0 ? 0.1 - $minimumPriority : 0;
        foreach ($subjectsWithPriority as &$subject) {
            $subject['priority'] += $priorityOffset;
        }
        unset($subject);
        usort($subjectsWithPriority, static fn(array $a, array $b): int => $b['priority'] <=> $a['priority']);

        $items = [];
        $daily = [];
        // Répartit les heures disponibles sur 30 jours sans programmer après l'examen.
        for ($date = $today; $date <= $end; $date = $date->modify('+1 day')) {
            $weekday = $date->format('l');
            $capacity = $availability[$weekday] ?? 0;
            $dateKey = $date->format('Y-m-d');
            // Attribue les heures du jour une à une à la matière la plus urgente proportionnellement.
            for ($hour = 0; $hour < $capacity; $hour++) {
                $eligible = array_filter($subjectsWithPriority, static fn(array $subject): bool => $subject['exam_date'] >= $dateKey);
                if ($eligible === []) {
                    // Aucune matière restante ne doit être planifiée après sa date d'examen.
                    break;
                }
                usort($eligible, static function (array $a, array $b): int {
                    $aRatio = $a['priority'] / ($a['assigned'] + 1);
                    $bRatio = $b['priority'] / ($b['assigned'] + 1);
                    return ($bRatio <=> $aRatio) ?: ($b['priority'] <=> $a['priority']);
                });
                $chosenId = $eligible[0]['id'];
                // Met à jour le compteur global et le total de la journée pour la matière retenue.
                foreach ($subjectsWithPriority as &$subject) {
                    if ($subject['id'] === $chosenId) {
                        $subject['assigned']++;
                        $daily[$dateKey][$chosenId] = ($daily[$dateKey][$chosenId] ?? 0) + 1;
                        break;
                    }
                }
                unset($subject);
            }
        }
        // Convertit les totaux quotidiens en lignes attendues par la base de données.
        foreach ($daily as $date => $bySubject) {
            foreach ($bySubject as $subjectId => $hours) {
                $items[] = ['subject_id' => $subjectId, 'study_date' => $date, 'hours' => $hours];
            }
        }
        $through = $end->format('Y-m-d');
        // Remplace les séances de cette période de manière atomique.
        (new StudyPlan($this->db))->replaceGenerated($userId, $today->format('Y-m-d'), $through, $items);

        $names = [];
        // Prépare une correspondance des identifiants vers les noms pour la réponse destinée au navigateur.
        foreach ($subjectsWithPriority as $subject) {
            $names[$subject['id']] = $subject['name'];
        }
        $schedule = [];
        // Produit la structure de séances consommée par le rendu JavaScript.
        foreach ($daily as $date => $bySubject) {
            $schedule[] = [
                'date' => $date,
                'day' => Availability::DAYS[(new DateTimeImmutable($date))->format('l')],
                'items' => array_map(
                    static fn(int $id, int $hours): array => ['subject' => $names[$id], 'hours' => $hours],
                    array_keys($bySubject),
                    array_values($bySubject)
                ),
            ];
        }
        $totals = [];
        // Exclut du graphique les matières auxquelles aucune heure n'a été attribuée.
        foreach ($subjectsWithPriority as $subject) {
            if ($subject['assigned'] > 0) {
                $totals[] = [
                    'name' => $subject['name'],
                    'hours' => $subject['assigned'],
                    'percentage' => round($subject['assigned'] * 100 / max(1, array_sum(array_column($subjectsWithPriority, 'assigned'))), 1),
                ];
            }
        }
        echo json_encode([
            'message' => 'Planning généré et enregistré.',
            'schedule' => $schedule,
            'totals' => $totals,
            'total_hours' => array_sum(array_column($subjectsWithPriority, 'assigned')),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
