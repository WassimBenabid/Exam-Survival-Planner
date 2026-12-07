<?php
declare(strict_types=1);

final class Exam
{
    public function __construct(private PDO $db) {}

    // Joint la matière pour n'afficher que les examens de l'utilisateur demandé.
    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT e.id, e.subject_id, e.exam_date, s.name AS subject_name
             FROM exams e INNER JOIN subjects s ON s.id = e.subject_id
             WHERE s.user_id = :user_id ORDER BY e.exam_date'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    // Insère l'examen ou remplace sa date si cette matière possède déjà une échéance.
    public function upsert(int $subjectId, int $userId, string $examDate): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO exams (subject_id, exam_date)
             SELECT id, :exam_date FROM subjects WHERE id = :subject_id AND user_id = :user_id
             ON DUPLICATE KEY UPDATE exam_date = VALUES(exam_date)'
        );
        $statement->execute(['exam_date' => $examDate, 'subject_id' => $subjectId, 'user_id' => $userId]);
    }

    // Confirme la propriété par jointure avant de modifier un examen existant.
    public function update(int $id, int $subjectId, int $userId, string $examDate): bool
    {
        $statement = $this->db->prepare(
            'UPDATE exams e INNER JOIN subjects s ON s.id = e.subject_id
             SET e.subject_id = :subject_id, e.exam_date = :exam_date
             WHERE e.id = :id AND s.user_id = :user_id'
        );
        $statement->execute([
            'subject_id' => $subjectId, 'exam_date' => $examDate, 'id' => $id, 'user_id' => $userId,
        ]);
        // Un résultat nul peut signifier que les valeurs étaient identiques, plutôt qu'un examen absent.
        if ($statement->rowCount() > 0) {
            return true;
        }
        // Confirme l'existence et la propriété après une mise à jour sans changement de ligne.
        $check = $this->db->prepare(
            'SELECT 1 FROM exams e INNER JOIN subjects s ON s.id = e.subject_id
             WHERE e.id = :id AND s.user_id = :user_id'
        );
        $check->execute(['id' => $id, 'user_id' => $userId]);
        return (bool) $check->fetchColumn();
    }

    // Le filtre propriétaire s'applique également à la suppression.
    public function delete(int $id, int $userId): bool
    {
        $statement = $this->db->prepare(
            'DELETE e FROM exams e INNER JOIN subjects s ON s.id = e.subject_id
             WHERE e.id = :id AND s.user_id = :user_id'
        );
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    public function countForUser(int $userId): int
    {
        // Compte uniquement les examens liés aux matières du propriétaire.
        $statement = $this->db->prepare(
            'SELECT COUNT(*) FROM exams e INNER JOIN subjects s ON s.id = e.subject_id WHERE s.user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }

    // Sélectionne la prochaine échéance future pour le tableau de bord.
    public function nextForUser(int $userId): ?array
    {
        $statement = $this->db->prepare(
            'SELECT s.name AS subject_name, e.exam_date FROM exams e
             INNER JOIN subjects s ON s.id = e.subject_id
             WHERE s.user_id = :user_id AND e.exam_date >= CURRENT_DATE
             ORDER BY e.exam_date LIMIT 1'
        );
        $statement->execute(['user_id' => $userId]);
        $exam = $statement->fetch();
        return $exam ?: null;
    }
}
