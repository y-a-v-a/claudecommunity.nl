<?php

declare(strict_types=1);

use App\Model\Meetup;

/**
 * Meetups as a compact timeline: date, title, place.
 *
 * @var list<Meetup> $meetups
 */

?>
<ol class="timeline">
<?php foreach ($meetups as $meetup): ?>
  <li class="timeline__item<?= $meetup->isUpcoming() ? ' is-upcoming' : '' ?>">
    <time class="timeline__date" datetime="<?= e($meetup->startsAt->format('Y-m-d\TH:i')) ?>">
      <?= e($meetup->startsAt->format('j M Y')) ?>
    </time>
    <div class="timeline__body">
      <a class="timeline__title" href="<?= e($meetup->url()) ?>"><?= e($meetup->title) ?></a>
      <span class="timeline__place">
        <?= e($meetup->city) ?><?= $meetup->isUpcoming() ? ' · upcoming' : '' ?>
      </span>
    </div>
  </li>
<?php endforeach; ?>
</ol>
