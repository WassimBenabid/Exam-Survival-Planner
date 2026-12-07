<?php
declare(strict_types=1);

final class SubjectController
{
    public function __construct(private PDO $db) {}

    // Traite les actions de gestion et prépare la liste de matières de l'utilisateur.
    public function index(): void
    {
        $userId = require_auth();
        $user = (new User($this->db))->find($userId);
        $page = 'subjects';
        $model = new Subject($this->db);
        $error = '';
        // Les changements de matières ne sont traités qu'après une soumission du formulaire.
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Toutes les opérations qui modifient les données exigent un jeton CSRF valide.
            verify_csrf();
            $action = post_string('action');
            if ($action === 'delete') {
                // La suppression vérifie dans le modèle que la matière appartient bien à cet utilisateur.
                if (!$model->delete(post_int('id') ?? 0, $userId)) {
                    $error = 'Matière introuvable ou accès refusé.';
                } else {
                    set_flash('success', 'La matière et ses éléments associés ont été supprimés.');
                    redirect('subjects');
                }
            } elseif ($action === 'save') {
                // Vérifie les limites métier avant d'insérer ou modifier une matière.
                $id = post_int('id') ?? 0;
                $name = trim(post_string('name'));
                $difficulty = filter_var($_POST['difficulty'] ?? null, FILTER_VALIDATE_INT);
                $coefficient = filter_var($_POST['coefficient'] ?? null, FILTER_VALIDATE_FLOAT);
                if ($name === '' || mb_strlen($name) > 100 || $difficulty === false || $difficulty < 1 || $difficulty > 5
                    || $coefficient === false || $coefficient < 0.1 || $coefficient > 20) {
                    $error = 'Vérifiez le nom, la difficulté (1–5) et le coefficient (0,1–20).';
                } else {
                    // Les violations d'unicité sont présentées comme une erreur de formulaire compréhensible.
                    try {
                        // Distingue la modification d'une matière de sa première création.
                        if ($id > 0) {
                            // Un identifiant fourni correspond à une modification; sinon la matière est nouvelle.
                            if (!$model->update($id, $userId, $name, $difficulty, $coefficient)) {
                                $error = 'Matière introuvable ou accès refusé.';
                            }
                        } else {
                            $model->create($userId, $name, $difficulty, $coefficient);
                        }
                        if ($error === '') {
                            set_flash('success', $id > 0 ? 'Matière modifiée.' : 'Matière ajoutée.');
                            redirect('subjects');
                        }
                    } catch (PDOException $exception) {
                        // Le nom d'une matière doit rester unique pour un même utilisateur.
                        if ($exception->getCode() === '23000') {
                            $error = 'Vous avez déjà une matière portant ce nom.';
                        } else {
                            throw $exception;
                        }
                    }
                }
            }
        }
        $subjects = $model->allForUser($userId);
        $editSubject = null;
        $editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
        if ($editId) {
            // Préremplit le formulaire uniquement avec une matière appartenant à l'utilisateur.
            foreach ($subjects as $subject) {
                if ((int) $subject['id'] === $editId) {
                    $editSubject = $subject;
                    break;
                }
            }
        }
        $pageTitle = 'Mes matières';
        $viewContent = __DIR__ . '/../views/subjects.php';
        require __DIR__ . '/../views/layout.php';
    }
}
