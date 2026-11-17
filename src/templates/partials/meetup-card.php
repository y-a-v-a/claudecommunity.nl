<?php

declare(strict_types=1);

use App\Model\Meetup;

/**
 * A meetup as a card in a grid.
 *
 * @var Meetup $meetup
 * @var string $heading Heading element to use, so the page outline stays correct.
 */

$heading ??= 'h3';

?>
<article class="meetup-card">
  <a class="meetup-card__media frame" href="<?= e($meetup->url()) ?>" tabindex="-1" aria-hidden="true">
    <?= partial('meetup-media', ['meetup' => $meetup]) ?>
  </a>
  <div class="meetup-card__body">
    <p class="meta">
      <time datetime="<?= e($meetup->startsAt->format('Y-m-d\TH:i')) ?>"><?= e($meetup->startsAt->format('D j M Y')) ?></time>
      <span class="meta__sep" aria-hidden="true">/</span>
      <span><?= e($meetup->city) ?></span>
    </p>
    <<?= $heading ?> class="meetup-card__title"><a href="<?= e($meetup->url()) ?>"><?= e($meetup->title) ?></a></<?= $heading ?>>
    <p class="meetup-card__summary"><?= e($meetup->summary) ?></p>
    <?= partial('people', ['ambassadors' => $meetup->ambassadors]) ?>
  </div>
</article>
