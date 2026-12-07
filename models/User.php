<?php
declare(strict_types=1);

final class User
{
    public function __construct(private PDO $db) {}

    // Récupère aussi le hachage du mot de passe pour les contrôles d'authentification.
    public function findByEmail(string $email): ?array
    {
        $statement = $this->db->prepare('SELECT id, fullname, email, password FROM users WHERE email = :email');
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    // Hache toujours le mot de passe avant de l'enregistrer en base.
    public function create(string $fullname, string $email, string $password): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (fullname, email, password) VALUES (:fullname, :email, :password)'
        );
        $statement->execute([
            'fullname' => $fullname,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        return (int) $this->db->lastInsertId();
    }

    // Retourne uniquement les informations nécessaires aux pages authentifiées.
    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, fullname, email FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    // Cette lecture privée permet au contrôleur de vérifier le mot de passe actuel.
    public function findForAccountUpdate(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT id, fullname, email, password FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();
        return $user ?: null;
    }

    // L'identifiant exclu permet à l'utilisateur de conserver sa propre adresse.
    public function emailInUseByAnotherUser(string $email, int $userId): bool
    {
        $statement = $this->db->prepare(
            'SELECT 1 FROM users WHERE email = :email AND id <> :id LIMIT 1'
        );
        $statement->execute(['email' => $email, 'id' => $userId]);
        return (bool) $statement->fetchColumn();
    }

    // Conserve l'ancien mot de passe si aucun nouveau mot de passe n'est demandé.
    public function updateAccount(int $id, string $fullname, string $email, ?string $newPassword): void
    {
        // Une mise à jour des coordonnées seules ne touche pas au hachage enregistré.
        if ($newPassword === null) {
            $statement = $this->db->prepare(
                'UPDATE users SET fullname = :fullname, email = :email WHERE id = :id'
            );
            $statement->execute(['fullname' => $fullname, 'email' => $email, 'id' => $id]);
            return;
        }

        // Le nouveau mot de passe est haché avant toute écriture en base.
        $statement = $this->db->prepare(
            'UPDATE users SET fullname = :fullname, email = :email, password = :password WHERE id = :id'
        );
        $statement->execute([
            'fullname' => $fullname,
            'email' => $email,
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => $id,
        ]);
    }
}
