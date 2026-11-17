<?php

declare(strict_types=1);

use App\Ascii\Banner;
use App\Ascii\Clawd;
use App\Model\Ambassador;
use App\Model\Meetup;

/**
 * @var list<Meetup> $upcoming
 * @var list<Meetup> $recent
 * @var list<Ambassador> $ambassadors
 * @var array{meetups: int, cities: int, ambassadors: int, since: ?DateTimeImmutable} $stats
 */

$next = $upcoming[0] ?? null;

?>
<section class="hero">
  <div class="wrap hero__grid">
    <div class="hero__text">
      <p class="hello"><span class="hello__star" aria-hidden="true">✻</span> Welcome to the Dutch Claude community</p>
      <h1 class="hero__title">
        <span class="visually-hidden">Claude Community Nederland</span>
        <?= Banner::svg("CLAUDE\nCOMMUNITY", 'hero__banner') ?>
      </h1>
      <p class="lead">
        Meetups, talks and good company for everyone in the Netherlands who builds, works or
        tinkers with Claude. Organised by volunteer ambassadors, free to attend, open to all levels.
      </p>
      <p class="actions">
<?php if ($next !== null): ?>
        <a class="button" href="<?= e($next->url()) ?>">Next up: <?= e($next->city) ?>, <?= e($next->startsAt->format('j M')) ?> <span aria-hidden="true">→</span></a>
<?php endif; ?>
        <a class="button button--quiet" href="/meetups">See all meetups</a>
      </p>
    </div>

    <div class="hero__mascot" aria-hidden="true">
      <p class="bubble">Hoi! Kom je ook?</p>
      <div class="hero__stage">
        <pre class="hero__tulips">@  @
|/ |/</pre>
        <?= Clawd::svg('wave', 'hero__clawd') ?>
        <pre class="hero__tulips">@
|/</pre>
      </div>
    </div>
  </div>

  <div class="wrap">
    <dl class="stats">
      <div class="stats__item">
        <dt>meetups</dt>
        <dd><?= e((string) $stats['meetups']) ?></dd>
      </div>
      <div class="stats__item">
        <dt>cities</dt>
        <dd><?= e((string) $stats['cities']) ?></dd>
      </div>
      <div class="stats__item">
        <dt>ambassadors</dt>
        <dd><?= e((string) $stats['ambassadors']) ?></dd>
      </div>
<?php if ($stats['since'] !== null): ?>
      <div class="stats__item">
        <dt>meeting up since</dt>
        <dd><?= e($stats['since']->format('M Y')) ?></dd>
      </div>
<?php endif; ?>
    </dl>
  </div>
</section>

<section class="section" aria-labelledby="coming-up">
  <div class="wrap">
    <header class="section-head">
      <div>
        <p class="kicker">Coming up</p>
        <h2 id="coming-up">Join us at the next meetup</h2>
      </div>
      <a class="more" href="/meetups.ics">Subscribe to the calendar <span aria-hidden="true">↓</span></a>
    </header>

<?php if ($upcoming === []): ?>
    <div class="empty">
      <?= Clawd::svg('idle', 'empty__clawd') ?>
      <p><strong>Nothing on the calendar right now.</strong> New meetups are announced here as soon as a date and a venue are set.</p>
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

<?php if ($recent !== []): ?>
<section class="section section--tinted" aria-labelledby="track-record">
  <div class="wrap">
    <header class="section-head">
      <div>
        <p class="kicker">Track record</p>
        <h2 id="track-record">What we have been up to</h2>
      </div>
      <a class="more" href="/meetups#track-record">All <?= e((string) $stats['meetups']) ?> meetups <span aria-hidden="true">→</span></a>
    </header>
    <div class="card-grid">
<?php foreach ($recent as $meetup): ?>
      <?= partial('meetup-card', ['meetup' => $meetup]) ?>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($ambassadors !== []): ?>
<section class="section" aria-labelledby="ambassadors">
  <div class="wrap">
    <header class="section-head">
      <div>
        <p class="kicker">The people</p>
        <h2 id="ambassadors">Meet the ambassadors</h2>
      </div>
      <a class="more" href="/ambassadors">All ambassadors <span aria-hidden="true">→</span></a>
    </header>
    <div class="ambassador-grid">
<?php foreach ($ambassadors as $ambassador): ?>
      <?= partial('ambassador-card', ['ambassador' => $ambassador]) ?>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section--last">
  <div class="wrap">
    <div class="callout">
      <div>
        <h2 class="callout__title">Got a story, a demo or a room?</h2>
        <p>
          Every meetup runs on people sharing what they made, what broke and what surprised them.
          Speakers and hosts from all over the Netherlands are welcome.
        </p>
      </div>
      <a class="button" href="/about#join-in">How to join in <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>
