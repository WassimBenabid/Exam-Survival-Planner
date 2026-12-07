<?php
declare(strict_types=1);

final class Availability
{
    public const DAYS = [
        'Monday' => 'Lundi', 'Tuesday' => 'Mardi', 'Wednesday' => 'Mercredi',
        'Thursday' => 'Jeudi', 'Friday' => 'Vendredi', 'Saturday' => 'Samedi', 'Sunday' => 'Dimanche',
    ];

    public function __construct(private PDO $db) {}

    // Complète avec zéro les jours sans enregistrement de disponibilité.
    public function allForUser(int $userId): array
    {
        $statement = $this->db->prepare('SELECT day_name, available_hours FROM availabilities WHERE user_id = :user_id');
        $statement->execute(['user_id' => $userId]);
        $hours = array_fill_keys(array_keys(self::DAYS), 0);
        // Remplace les zéros par les valeurs effectivement enregistrées pour chaque jour.
        foreach ($statement->fetchAll() as $row) {
            $hours[$row['day_name']] = (int) $row['available_hours'];
        }
        return $hours;
    }

    // L'upsert permet d'enregistrer aussi bien une première saisie qu'une mise à jour.
    public function saveForUser(int $userId, array $hours): void
    {
        $statement = $this->db->prepare(
            'INSERT INTO availabilities (user_id, day_name, available_hours)
             VALUES (:user_id, :day_name, :available_hours)
             ON DUPLICATE KEY UPDATE available_hours = VALUES(available_hours)'
        );
        // L'upsert crée ou actualise séparément la disponibilité de chaque jour.
        foreach (self::DAYS as $day => $_label) {
            $statement->execute([
                'user_id' => $userId,
                'day_name' => $day,
                'available_hours' => $hours[$day],
            ]);
        }
    }
}
