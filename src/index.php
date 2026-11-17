<?php

declare(strict_types=1);

/**
 * Placeholder landing page for claudecommunity.nl.
 *
 * In development (APP_ENV=dev, set by compose.yaml) it also shows a small
 * status panel confirming that PHP and the MySQL connection work.
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * @return array{ok: bool, detail: string}
 */
function databaseStatus(): array
{
    $host = getenv('DB_HOST') ?: '';
    if ($host === '') {
        return ['ok' => false, 'detail' => 'DB_HOST is niet ingesteld'];
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        getenv('DB_PORT') ?: '3306',
        getenv('DB_NAME') ?: ''
    );

    try {
        $pdo = new PDO($dsn, getenv('DB_USER') ?: '', getenv('DB_PASSWORD') ?: '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]);

        return ['ok' => true, 'detail' => 'MySQL ' . $pdo->query('SELECT VERSION()')->fetchColumn()];
    } catch (PDOException $exception) {
        return ['ok' => false, 'detail' => $exception->getMessage()];
    }
}

$isDev = getenv('APP_ENV') === 'dev';
$database = $isDev ? databaseStatus() : null;

?>
<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Claude Community Nederland</title>
  <meta name="description" content="De Nederlandse community rond Claude: meetups, events en kennisdeling.">
  <style>
    :root {
      color-scheme: light dark;
      --bg: #faf7f2;
      --fg: #1f1d1a;
      --muted: #6b665e;
      --accent: #b8562f;
      --card: #ffffff;
      --border: #e6dfd3;
      --ok: #2f7d4f;
      --bad: #b3261e;
    }
    @media (prefers-color-scheme: dark) {
      :root {
        --bg: #1a1816;
        --fg: #f2eee7;
        --muted: #a39c90;
        --accent: #e08a62;
        --card: #24211e;
        --border: #3a3530;
        --ok: #6cc08b;
        --bad: #f2867d;
      }
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 2rem 1rem;
      background: var(--bg);
      color: var(--fg);
      font: 1.0625rem/1.6 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }
    main { width: 100%; max-width: 38rem; }
    .eyebrow {
      margin: 0 0 .5rem;
      color: var(--accent);
      font-size: .8125rem;
      font-weight: 600;
      letter-spacing: .08em;
      text-transform: uppercase;
    }
    h1 {
      margin: 0 0 1rem;
      font-size: clamp(2rem, 6vw, 3rem);
      line-height: 1.1;
      letter-spacing: -.02em;
      text-wrap: balance;
    }
    p { margin: 0 0 1rem; }
    .lead { color: var(--muted); font-size: 1.1875rem; }
    .status {
      margin-top: 2.5rem;
      padding: 1rem 1.25rem;
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: .75rem;
      font-size: .9375rem;
    }
    .status h2 {
      margin: 0 0 .5rem;
      color: var(--muted);
      font-size: .8125rem;
      letter-spacing: .06em;
      text-transform: uppercase;
    }
    .status dl {
      margin: 0;
      display: grid;
      grid-template-columns: auto 1fr;
      gap: .25rem 1rem;
    }
    .status dt { color: var(--muted); }
    .status dd { margin: 0; overflow-wrap: anywhere; }
    .ok { color: var(--ok); }
    .bad { color: var(--bad); }
    footer { margin-top: 2.5rem; color: var(--muted); font-size: .875rem; }
  </style>
</head>
<body>
  <main>
    <p class="eyebrow">Binnenkort</p>
    <h1>Claude Community Nederland</h1>
    <p class="lead">
      De plek voor de Nederlandse community rond Claude: meetups, events en
      kennisdeling.
    </p>
    <p>We zijn nog aan het bouwen. Kom binnenkort terug.</p>

<?php if ($database !== null): ?>
    <section class="status" aria-label="Ontwikkelstatus">
      <h2>Ontwikkelomgeving</h2>
      <dl>
        <dt>PHP</dt>
        <dd class="ok"><?= e(PHP_VERSION) ?></dd>
        <dt>Database</dt>
        <dd class="<?= $database['ok'] ? 'ok' : 'bad' ?>">
          <?= $database['ok'] ? 'verbonden' : 'geen verbinding' ?> &middot; <?= e($database['detail']) ?>
        </dd>
      </dl>
    </section>
<?php endif; ?>

    <footer>&copy; <?= date('Y') ?> claudecommunity.nl</footer>
  </main>
</body>
</html>
