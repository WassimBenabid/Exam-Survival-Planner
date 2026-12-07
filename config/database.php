<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            // Les valeurs par défaut correspondent à une installation WAMP classique.
            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $name = getenv('DB_NAME') ?: 'exam_survival_planner';
            $user = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: '';

            // Le nom de base est utilisé dans une commande SQL et doit donc rester un identifiant simple.
            if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
                throw new RuntimeException('DB_NAME contains invalid characters.');
            }

            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            // Crée la base avant de s'y connecter afin que l'application fonctionne sans import manuel préalable.
            $server = new PDO(
                sprintf('mysql:host=%s;charset=utf8mb4', $host),
                $user,
                $password,
                $options
            );
            $server->exec(
                sprintf(
                    'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
                    str_replace('`', '``', $name)
                )
            );

            self::$connection = new PDO(
                sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name),
                $user,
                $password,
                $options
            );
            self::initializeSchema();
        }

        return self::$connection;
    }

    private static function initializeSchema(): void
    {
        // Le schéma utilise des instructions séparées par des points-virgules.
        $schemaFile = __DIR__ . '/../database/schema.sql';
        $schema = file_get_contents($schemaFile);
        if ($schema === false) {
            throw new RuntimeException('Unable to read database/schema.sql.');
        }

        // Exécute chaque instruction afin de créer les tables manquantes sans effacer les tables existantes.
        foreach (array_filter(array_map('trim', preg_split('/;\s*(?:\R|$)/', $schema) ?: [])) as $statement) {
            self::$connection->exec($statement);
        }
    }
}
