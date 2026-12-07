<?php
declare(strict_types=1);

final class ExamController
{
    public function __construct(private PDO $db) {}

    // Traite les actions sur les examens puis prépare les données de la page.
    public function index(): void
    {
        $userId = require_auth();
        $user = (new User($this->db))->find($userId);
        $page = 'exams';
        $examModel = new Exam($this->db);
        $subjectModel = new Subject($this->db);
        $error = '';
        // Traite les modifications uniquement lors de l'envoi d'un formulaire.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Protège l'ajout, la modification et la suppression contre les requêtes CSRF.
            verify_csrf();
            $action = post_string('action');
            if ($action === 'delete') {
                // Le modèle refuse toute suppression d'un examen hors du compte connecté.
                if (!$examModel->delete(post_int('id') ?? 0, $userId)) {
                    $error = 'Examen introuvable ou accès refusé.';
                } else {
                    set_flash('success', 'Examen supprimé.');
                    redirect('exams');
                }
            } elseif ($action === 'save') {
                $id = post_int('id') ?? 0;
                $subjectId = filter_var($_POST['subject_id'] ?? null, FILTER_VALIDATE_INT);
                $examDateInput = post_string('exam_date');
                // L'interface utilise JJ/MM/AAAA; la base de données reçoit ensuite AAAA-MM-JJ.
                $date = preg_match('/^\d{2}\/\d{2}\/\d{4}$/D', $examDateInput)
                    ? DateTimeImmutable::createFromFormat('!d/m/Y', $examDateInput)
                    : false;
                $validDate = $date
                    && $date->format('d/m/Y') === $examDateInput
                    && $date->format('Y-m-d') >= date('Y-m-d');
                // Contrôle d'abord la propriété de la matière, puis le format et la période de l'examen.
                if (!$subjectId || !$subjectModel->belongsToUser($subjectId, $userId)) {
                    $error = 'Sélectionnez une matière qui vous appartient.';
                } elseif (!$validDate) {
                    $error = 'Saisissez une date valide au format JJ/MM/AAAA, qui ne soit pas dans le passé.';
                } else {
                    $examDate = $date->format('Y-m-d');
                    // Le modèle crée l'échéance ou met à jour celle déjà associée à la matière.
                    try {
                        if ($id > 0) {
                            if (!$examModel->update($id, $subjectId, $userId, $examDate)) {
                                $error = 'Examen introuvable ou accès refusé.';
                            }
                        } else {
                            $examModel->upsert($subjectId, $userId, $examDate);
                        }
                        if ($error === '') {
                            set_flash('success', $id > 0 ? 'Examen modifié.' : 'Examen enregistré.');
                            redirect('exams');
                        }
                    } catch (PDOException $exception) {
                        // Chaque matière n'accepte qu'un seul examen; les autres erreurs restent visibles.
                        if ($exception->getCode() === '23000') {
                            $error = 'Un examen est déjà associé à cette matière.';
                        } else {
                            throw $exception;
                        }
                    }
                }
            }
        }
        $subjects = $subjectModel->allForUser($userId);
        $exams = $examModel->allForUser($userId);
        $editExam = null;
        $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
        if ($editId) {
            // N'autorise la modification que d'un examen chargé pour l'utilisateur connecté.
            // N'autorise le préremplissage qu'avec un examen déjà présent dans la liste du propriétaire.
            foreach ($exams as $exam) {
                if ((int) $exam['id'] === $editId) {
                    $editExam = $exam;
                    break;
                }
            }
        }
        $pageTitle = 'Mes examens';
        $viewContent = __DIR__ . '/../views/exams.php';
        require __DIR__ . '/../views/layout.php';
    }
}
