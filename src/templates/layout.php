<?php

declare(strict_types=1);

use App\Ascii\Clawd;
use App\Ascii\Poster;
use App\Ascii\Skyline;

/**
 * Site layout: document head, header, footer.
 *
 * @var string $content
 * @var ?string $title
 * @var string $description
 * @var string $nav
 * @var ?string $path Path of this page, when it has one.
 * @var ?string $canonical
 * @var string $image
 * @var ?array<string, mixed> $jsonLd
 */

$siteName = 'Claude Community NL';
$fullTitle = $title === null ? $siteName . ' · Meetups for the Dutch Claude community' : $title . ' · ' . $siteName;

$links = [
    'meetups' => ['/meetups', 'Meetups'],
    'ambassadors' => ['/ambassadors', 'Ambassadors'],
    'about' => ['/about', 'About'],
];

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($fullTitle) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="color-scheme" content="light dark">
  <meta name="theme-color" content="#f5f0e6" media="(prefers-color-scheme: light)">
  <meta name="theme-color" content="#171614" media="(prefers-color-scheme: dark)">
<?php if ($canonical !== null): ?>
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
<?php endif; ?>
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($title ?? $siteName) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:image" content="<?= e($image) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <link rel="icon" href="<?= e(asset('img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="alternate" type="text/calendar" title="Upcoming meetups" href="/meetups.ics">
  <link rel="preload" href="<?= e(asset('fonts/instrument-sans-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= e(asset('fonts/fraunces-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php if ($jsonLd !== null): ?>
  <script type="application/ld+json"><?= json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <?= Poster::defs() ?>

  <header class="site-header">
    <div class="wrap site-header__inner">
      <a class="brand" href="/" aria-label="<?= e($siteName) ?>, home">
        <?= Clawd::svg('idle', 'brand__clawd') ?>
        <span class="brand__name">claude community<span class="brand__tld">.nl</span></span>
      </a>
      <nav class="site-nav" aria-label="Main">
<?php foreach ($links as $key => [$href, $label]): ?>
        <a href="<?= e($href) ?>"<?= $nav === $key ? ' aria-current="' . ($path === $href ? 'page' : 'true') . '"' : '' ?>><?= e($label) ?></a>
<?php endforeach; ?>
      </nav>
    </div>
  </header>

  <main id="main">
<?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="skyline" aria-hidden="true">
      <pre class="skyline__art"><?= e(Skyline::text()) ?></pre>
      <?= Clawd::svg('tulip', 'skyline__clawd') ?>
    </div>
    <div class="site-footer__body">
      <div class="wrap site-footer__grid">
        <div>
          <p class="site-footer__name">claude community<span class="brand__tld">.nl</span></p>
          <p>Meetups for everyone in the Netherlands who builds, works or tinkers with Claude.</p>
        </div>
        <nav class="site-footer__nav" aria-label="Footer">
          <a href="/meetups">Meetups</a>
          <a href="/ambassadors">Ambassadors</a>
          <a href="/about">About</a>
          <a href="/meetups.ics">Calendar feed</a>
        </nav>
        <p class="site-footer__note">
          Run by volunteer Claude Community Ambassadors. This is an independent community website,
          not an official Anthropic site. Claude is a trademark of Anthropic.
        </p>
      </div>
      <div class="wrap">
        <p class="site-footer__colophon"><span aria-hidden="true">✻</span> Made in the Netherlands, with Claude Code. <span lang="nl">Tot ziens!</span></p>
      </div>
    </div>
  </footer>
</body>
</html>
