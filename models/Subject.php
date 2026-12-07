<?php
declare(strict_types=1);

final class Subject
{
    public function __construct(private PDO $db) {}

    // Inclut la date d'examen si elle existe, en gardant toutes les matières du propriétaire.
    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT s.id, s.name, s.difficulty, s.coefficient, e.exam_date
             FROM subjects s LEFT JOIN exams e ON e.subject_id = s.id
             WHERE s.user_id = :user_id ORDER BY s.name'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    // Les paramètres positionnels correspondent à l'ordre des colonnes insérées.
    public function create(int $userId, string $name, int $difficulty, float $coefficient): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO subjects (user_id, name, difficulty, coefficient)
             VALUES (?, ?, ?, ?)'
        );
        $statement->execute([
            $userId, $name, $difficulty, $coefficient,
        ]);
    }

    // Le filtre par utilisateur empêche de modifier la matière d'un autre compte.
    public function update(int $id, int $userId, string $name, int $difficulty, float $coefficient): bool
    {
        $statement = $this->db->prepare(
            'UPDATE subjects SET name = :name, difficulty = :difficulty, coefficient = :coefficient
             WHERE id = :id AND user_id = :user_id'
        );
        $statement->execute([
            'name' => $name, 'difficulty' => $difficulty, 'coefficient' => $coefficient,
            'id' => $id, 'user_id' => $userId,
        ]);
        // rowCount vaut zéro si les valeurs sont inchangées; on vérifie alors si la matière existe quand même.
        if ($statement->rowCount() > 0) {
            return true;
        }
        return $this->belongsToUser($id, $userId);
    }

    // La suppression en cascade retire aussi l'examen et les séances liés à la matière.
    public function delete(int $id, int $userId): bool
    {
        $statement = $this->db->prepare('DELETE FROM subjects WHERE id = :id AND user_id = :user_id');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return $statement->rowCount() > 0;
    }

    // Vérifie la propriété avant qu'un contrôleur ne manipule une matière.
    public function belongsToUser(int $id, int $userId): bool
    {
        $statement = $this->db->prepare('SELECT 1 FROM subjects WHERE id = :id AND user_id = :user_id');
        $statement->execute(['id' => $id, 'user_id' => $userId]);
        return (bool) $statement->fetchColumn();
    }

    public function countForUser(int $userId): int
    {
        // Le tableau de bord utilise ce total sans charger toute la liste des matières.
        $statement = $this->db->prepare('SELECT COUNT(*) FROM subjects WHERE user_id = :user_id');
        $statement->execute(['user_id' => $userId]);
        return (int) $statement->fetchColumn();
    }

    // Ne renvoie que les matières qui ont une échéance encore à venir.
    public function planningData(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT s.id, s.name, s.difficulty, s.coefficient, e.exam_date
             FROM subjects s INNER JOIN exams e ON e.subject_id = s.id
             WHERE s.user_id = :user_id AND e.exam_date >= CURRENT_DATE'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }
}
