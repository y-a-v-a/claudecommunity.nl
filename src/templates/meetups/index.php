<?php

declare(strict_types=1);

use App\Ascii\Motif;
use App\Model\Meetup;

/**
 * @var list<Meetup> $upcoming
 * @var array<string, list<Meetup>> $pastByYear
 * @var int $pastCount
 * @var array<string, int> $cities
 * @var ?string $city
 * @var int $total
 */

?>
<?= partial('page-head', [
    'word' => 'MEETUPS',
    'title' => $city === null ? 'Meetups' : 'Meetups in ' . $city,
    'lead' => 'Evenings (and the occasional afternoon) of talks, demos and conversation about working with Claude. '
        . 'Here is what is planned, and everything that came before.',
]) ?>

<div class="wrap">
  <nav class="filter" aria-label="Filter meetups by city">
    <span class="filter__label">city</span>
    <a class="chip" href="/meetups"<?= $city === null ? ' aria-current="true"' : '' ?>>All <span class="chip__count"><?= e((string) $total) ?></span></a>
<?php foreach ($cities as $name => $count): ?>
    <a class="chip" href="/meetups?city=<?= e(slugify($name)) ?>"<?= $city === $name ? ' aria-current="true"' : '' ?>><?= e($name) ?> <span class="chip__count"><?= e((string) $count) ?></span></a>
<?php endforeach; ?>
  </nav>
</div>

<section class="section section--tight" aria-labelledby="coming-up">
  <div class="wrap">
    <header class="section-head">
      <div>
        <p class="kicker">Coming up</p>
        <h2 id="coming-up"><?= $city === null ? 'Planned meetups' : 'Planned in ' . e($city) ?></h2>
      </div>
      <a class="more" href="/meetups.ics">Subscribe to the calendar <span aria-hidden="true">↓</span></a>
    </header>

<?php if ($upcoming === []): ?>
    <div class="empty">
      <?= Motif::svg('tulip', 'empty__motif') ?>
      <p>
        <strong>Nothing planned<?= $city === null ? '' : ' in ' . e($city) ?> right now.</strong>
        New meetups show up here as soon as a date and a venue are set.
<?php if ($city !== null): ?>
        <a href="/meetups">See meetups in all cities.</a>
<?php endif; ?>
      </p>
    </div>
<?php else: ?>
    <div class="feature-list">
<?php foreach ($upcoming as $index => $meetup): ?>
      <?= partial('meetup-feature', ['meetup' => $meetup, 'eager' => $index === 0]) ?>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>

<section class="section section--tinted" aria-labelledby="track-record">
  <div class="wrap">
    <header class="section-head">
      <div>
        <p class="kicker">Track record</p>
        <h2 id="track-record"><?= e(plural($pastCount, 'meetup')) ?> so far<?= $city === null ? '' : ' in ' . e($city) ?></h2>
      </div>
    </header>

<?php if ($pastByYear === []): ?>
    <p class="muted">No past meetups to show yet.</p>
<?php endif; ?>
<?php foreach ($pastByYear as $year => $meetups): ?>
    <h3 class="year"><span><?= e((string) $year) ?></span> <span class="year__count"><?= e(plural(count($meetups), 'meetup')) ?></span></h3>
    <div class="card-grid">
<?php foreach ($meetups as $meetup): ?>
      <?= partial('meetup-card', ['meetup' => $meetup, 'heading' => 'h4']) ?>
<?php endforeach; ?>
    </div>
<?php endforeach; ?>
  </div>
</section>
