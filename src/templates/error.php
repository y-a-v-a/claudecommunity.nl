<?php

declare(strict_types=1);

use App\Ascii\Banner;

/**
 * Shown for missing pages and when something breaks.
 *
 * @var string $code
 * @var string $heading
 * @var string $message
 */

?>
<section class="error-page">
  <div class="wrap">
    <div class="error-page__art" aria-hidden="true">
      <?= Banner::svg($code, 'error-page__banner') ?>
      <pre class="error-page__bike">        ?
   __o
 _`\&lt;,_
(_)/ (_)</pre>
    </div>
    <h1 class="detail__title"><?= e($heading) ?></h1>
    <p class="lead"><?= e($message) ?></p>
    <p class="actions">
      <a class="button" href="/">Back to the start <span aria-hidden="true">→</span></a>
      <a class="button button--quiet" href="/meetups">See the meetups</a>
    </p>
  </div>
</section>
