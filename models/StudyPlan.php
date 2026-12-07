<?php
declare(strict_types=1);

final class StudyPlan
{
    public function __construct(private PDO $db) {}

    // Les totaux excluent les séances déjà passées.
    public function totalHours(int $userId): float
    {
        $statement = $this->db->prepare(
            'SELECT COALESCE(SUM(hours), 0) FROM study_plans WHERE user_id = :user_id AND study_date >= CURRENT_DATE'
        );
        $statement->execute(['user_id' => $userId]);
        return (float) $statement->fetchColumn();
    }

    // Limite le nombre de séances renvoyées à la période demandée.
    public function upcomingForUser(int $userId, int $days = 14): array
    {
        $statement = $this->db->prepare(
            'SELECT p.study_date, p.hours, s.name AS subject_name
             FROM study_plans p INNER JOIN subjects s ON s.id = p.subject_id
             WHERE p.user_id = :user_id AND p.study_date >= CURRENT_DATE
             ORDER BY p.study_date, s.name LIMIT :limit'
        );
        $statement->bindValue('user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue('limit', $days * 10, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }

    // Regroupe les heures par matière pour les graphiques de progression.
    public function upcomingTotals(int $userId): array
    {
        $statement = $this->db->prepare(
            'SELECT s.name AS subject_name, SUM(p.hours) AS hours
             FROM study_plans p INNER JOIN subjects s ON s.id = p.subject_id
             WHERE p.user_id = :user_id AND p.study_date >= CURRENT_DATE
             GROUP BY s.id, s.name ORDER BY s.name'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    // Une transaction évite de laisser un planning partiellement remplacé en cas d'erreur.
    public function replaceGenerated(int $userId, string $from, string $through, array $items): void
    {
        $this->db->beginTransaction();
        try {
            $delete = $this->db->prepare(
                'DELETE FROM study_plans WHERE user_id = :user_id AND study_date BETWEEN :from_date AND :through_date'
            );
            $delete->execute(['user_id' => $userId, 'from_date' => $from, 'through_date' => $through]);
            $insert = $this->db->prepare(
                'INSERT INTO study_plans (user_id, subject_id, study_date, hours)
                 VALUES (:user_id, :subject_id, :study_date, :hours)'
            );
            foreach ($items as $item) {
                $insert->execute([
                    'user_id' => $userId, 'subject_id' => $item['subject_id'],
                    'study_date' => $item['study_date'], 'hours' => $item['hours'],
                ]);
            }
                // Valide les suppressions et insertions ensemble uniquement si toute la génération a réussi.
            $this->db->commit();
        } catch (Throwable $exception) {
                // Annule aussi les suppressions si une insertion échoue en cours de génération.
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }
}
