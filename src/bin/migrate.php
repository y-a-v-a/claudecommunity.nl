<?php

declare(strict_types=1);

/**
 * Database migrations and seed data, from the command line.
 *
 *   php bin/migrate.php            apply migrations that have not run yet
 *   php bin/migrate.php status     list migrations and whether they ran
 *   php bin/migrate.php seed       load the seed data (safe to repeat)
 *
 * On hosting without shell access, import the same .sql files in order
 * through phpMyAdmin instead: database/migrations first, then database/seeds.
 */

use App\Support\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../app/bootstrap.php';
$pdo = (new Database($config))->pdo();
$command = $argv[1] ?? 'migrate';

/**
 * Split a .sql file into statements. This is a simple splitter, not an SQL
 * parser, so the files have to follow three rules:
 *   - a statement ends with a semicolon at the end of a line;
 *   - comments are whole lines starting with "--", never after a statement;
 *   - no text value may contain a line that ends in ";" or starts with "--".
 *
 * @return list<string>
 */
function sql_statements(string $file): array
{
    $lines = array_filter(
        preg_split('/\R/', (string) file_get_contents($file)) ?: [],
        static fn (string $line): bool => !str_starts_with(ltrim($line), '--')
    );

    $statements = preg_split('/;[ \t]*(?:\n|$)/', implode("\n", $lines)) ?: [];

    return array_values(array_filter(array_map('trim', $statements), static fn (string $sql): bool => $sql !== ''));
}

/**
 * @return list<string>
 */
function sql_files(string $directory): array
{
    $files = glob($directory . '/*.sql') ?: [];
    sort($files);

    return $files;
}

$pdo->exec(
    'CREATE TABLE IF NOT EXISTS schema_migrations (
        filename   VARCHAR(190) NOT NULL PRIMARY KEY,
        applied_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
);

$applied = $pdo->query('SELECT filename FROM schema_migrations')->fetchAll(PDO::FETCH_COLUMN);
$migrations = sql_files(__DIR__ . '/../database/migrations');

switch ($command) {
    case 'status':
        foreach ($migrations as $file) {
            $name = basename($file);
            echo (in_array($name, $applied, true) ? '  applied  ' : '  pending  ') . $name . PHP_EOL;
        }
        break;

    case 'migrate':
        $ran = 0;
        foreach ($migrations as $file) {
            $name = basename($file);
            if (in_array($name, $applied, true)) {
                continue;
            }

            echo 'Applying ' . $name . ' ... ';
            foreach (sql_statements($file) as $statement) {
                $pdo->exec($statement);
            }
            $pdo->prepare('INSERT INTO schema_migrations (filename) VALUES (?)')->execute([$name]);
            echo 'done' . PHP_EOL;
            $ran++;
        }
        echo $ran === 0 ? 'Nothing to migrate.' . PHP_EOL : 'Applied ' . $ran . ' migration(s).' . PHP_EOL;
        break;

    case 'seed':
        foreach (sql_files(__DIR__ . '/../database/seeds') as $file) {
            echo 'Seeding ' . basename($file) . ' ... ';
            $pdo->beginTransaction();
            foreach (sql_statements($file) as $statement) {
                $pdo->exec($statement);
            }
            $pdo->commit();
            echo 'done' . PHP_EOL;
        }
        break;

    default:
        fwrite(STDERR, "Unknown command '$command'. Use: migrate, status or seed." . PHP_EOL);
        exit(1);
}
