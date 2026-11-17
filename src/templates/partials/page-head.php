<?php

declare(strict_types=1);

use App\Ascii\Banner;

/**
 * Top of an overview page: the page name in block letters and an introduction.
 *
 * @var string $word  The page name, drawn in block letters.
 * @var string $title The same heading for screen readers and search engines.
 * @var string $lead  Introduction, plain text.
 */

?>
<header class="page-head">
  <div class="wrap">
    <h1 class="page-head__title">
      <span class="visually-hidden"><?= e($title) ?></span>
      <?= Banner::svg($word, 'page-head__banner', scale: 0.6) ?>
    </h1>
    <p class="lead"><?= e($lead) ?></p>
  </div>
</header>
