<?php

declare(strict_types=1);

use App\Model\Ambassador;

/**
 * An ambassador as a card.
 *
 * @var Ambassador $ambassador
 * @var string $heading Heading element to use.
 */

$heading ??= 'h3';

?>
<article class="ambassador-card">
  <span class="avatar" aria-hidden="true"><?= e($ambassador->initials()) ?></span>
  <div class="ambassador-card__body">
    <<?= $heading ?> class="ambassador-card__name"><a href="<?= e($ambassador->url()) ?>"><?= e($ambassador->name) ?></a></<?= $heading ?>>
    <p class="tag"><?= e($ambassador->discipline) ?></p>
    <p class="meta">
      <span><?= e($ambassador->city) ?></span>
<?php if ($ambassador->meetupCount !== null): ?>
      <span class="meta__sep" aria-hidden="true">/</span>
      <span><?= e(plural($ambassador->meetupCount, 'meetup')) ?></span>
<?php endif; ?>
    </p>
  </div>
<?php if ($ambassador->linkedinUrl !== null): ?>
  <a class="ambassador-card__link" href="<?= e($ambassador->linkedinUrl) ?>" rel="noopener me">
    LinkedIn<span class="visually-hidden"> profile of <?= e($ambassador->name) ?></span> <span aria-hidden="true">↗</span>
  </a>
<?php endif; ?>
</article>
