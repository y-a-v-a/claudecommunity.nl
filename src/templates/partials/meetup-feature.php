<?php

declare(strict_types=1);

use App\Model\Meetup;

/**
 * An upcoming meetup, shown large with everything needed to decide and sign up.
 *
 * @var Meetup $meetup
 * @var string $heading Heading element to use.
 * @var bool $eager Load the image immediately.
 */

$heading ??= 'h3';
$eager ??= false;

?>
<article class="feature">
  <a class="feature__media frame" href="<?= e($meetup->url()) ?>" tabindex="-1" aria-hidden="true">
    <?= partial('meetup-media', ['meetup' => $meetup, 'eager' => $eager]) ?>
  </a>
  <div class="feature__body">
    <p class="meta">
      <span class="badge"><?= e($meetup->countdown()) ?></span>
      <time datetime="<?= e($meetup->startsAt->format('Y-m-d\TH:i')) ?>"><?= e($meetup->startsAt->format('l j F Y')) ?></time>
    </p>
    <<?= $heading ?> class="feature__title"><a href="<?= e($meetup->url()) ?>"><?= e($meetup->title) ?></a></<?= $heading ?>>
    <dl class="facts">
      <div><dt>when</dt><dd><?= e($meetup->timeRange()) ?></dd></div>
      <div><dt>where</dt><dd><?= e($meetup->location) ?>, <?= e($meetup->city) ?></dd></div>
    </dl>
    <p class="feature__summary"><?= e($meetup->summary) ?></p>
    <?= partial('people', ['ambassadors' => $meetup->ambassadors]) ?>
    <p class="actions">
<?php if ($meetup->lumaUrl !== null): ?>
      <a class="button" href="<?= e($meetup->lumaUrl) ?>" rel="noopener">Register on Luma <span aria-hidden="true">↗</span></a>
<?php endif; ?>
      <a class="button button--quiet" href="<?= e($meetup->url()) ?>">Details<span class="visually-hidden"> about <?= e($meetup->title) ?></span> <span aria-hidden="true">→</span></a>
    </p>
  </div>
</article>
