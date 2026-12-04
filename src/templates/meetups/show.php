<?php

declare(strict_types=1);

use App\Model\Meetup;

/**
 * @var Meetup $meetup
 * @var array{previous: ?Meetup, next: ?Meetup} $neighbours
 */

$upcoming = $meetup->isUpcoming();

?>
<article class="detail">
  <div class="wrap">
    <p class="crumbs"><a href="/meetups"><span aria-hidden="true">←</span> All meetups</a></p>

    <header class="detail__head">
      <p class="meta">
<?php if ($upcoming): ?>
        <span class="badge"><?= e($meetup->countdown()) ?></span>
<?php else: ?>
        <span class="badge badge--quiet">past meetup</span>
<?php endif; ?>
        <a href="/meetups?city=<?= e(slugify($meetup->city)) ?>"><?= e($meetup->city) ?></a>
      </p>
      <h1 class="detail__title"><?= e($meetup->title) ?></h1>
    </header>

    <div class="detail__grid">
      <div class="detail__main">
        <div class="detail__media frame">
          <?= partial('meetup-media', ['meetup' => $meetup, 'eager' => true]) ?>
        </div>
        <p class="detail__summary"><?= e($meetup->summary) ?></p>
      </div>

      <aside class="panel" aria-label="Meetup details">
        <p class="panel__title">details</p>
        <dl class="facts facts--stacked">
          <div>
            <dt>date</dt>
            <dd><time datetime="<?= e($meetup->startsAt->format('Y-m-d\TH:i')) ?>"><?= e($meetup->startsAt->format('l j F Y')) ?></time></dd>
          </div>
          <div>
            <dt>time</dt>
            <dd><?= e($meetup->timeRange()) ?></dd>
          </div>
          <div>
            <dt>where</dt>
            <dd><?= e($meetup->location) ?><br><?= e($meetup->city) ?></dd>
          </div>
<?php if ($meetup->hosts !== []): ?>
          <div>
            <dt>hosted by</dt>
            <dd><?= partial('people', ['ambassadors' => $meetup->hosts, 'label' => 'Ambassadors hosting']) ?></dd>
          </div>
<?php endif; ?>
<?php if ($meetup->speakers !== []): ?>
          <div>
            <dt><?= count($meetup->speakers) === 1 ? 'guest speaker' : 'guest speakers' ?></dt>
            <dd><?= partial('people', ['ambassadors' => $meetup->speakers, 'label' => 'Ambassadors speaking as a guest']) ?></dd>
          </div>
<?php endif; ?>
        </dl>
<?php if ($meetup->lumaUrl !== null): ?>
        <p class="panel__actions">
          <a class="button<?= $upcoming ? '' : ' button--quiet' ?>" href="<?= e($meetup->lumaUrl) ?>" rel="noopener">
            <?= $upcoming ? 'Register on Luma' : 'View on Luma' ?> <span aria-hidden="true">↗</span>
          </a>
        </p>
        <p class="panel__note"><?= e(display_url($meetup->lumaUrl)) ?></p>
<?php endif; ?>
      </aside>
    </div>

<?php if ($neighbours['previous'] !== null || $neighbours['next'] !== null): ?>
    <nav class="pager" aria-label="Other meetups">
<?php if ($neighbours['previous'] !== null): ?>
      <a class="pager__link" href="<?= e($neighbours['previous']->url()) ?>">
        <span class="pager__label"><span aria-hidden="true">←</span> Earlier</span>
        <span class="pager__title"><?= e($neighbours['previous']->title) ?></span>
        <span class="pager__meta"><?= e($neighbours['previous']->city) ?>, <?= e($neighbours['previous']->startsAt->format('j M Y')) ?></span>
      </a>
<?php else: ?>
      <span></span>
<?php endif; ?>
<?php if ($neighbours['next'] !== null): ?>
      <a class="pager__link pager__link--next" href="<?= e($neighbours['next']->url()) ?>">
        <span class="pager__label">Later <span aria-hidden="true">→</span></span>
        <span class="pager__title"><?= e($neighbours['next']->title) ?></span>
        <span class="pager__meta"><?= e($neighbours['next']->city) ?>, <?= e($neighbours['next']->startsAt->format('j M Y')) ?></span>
      </a>
<?php endif; ?>
    </nav>
<?php endif; ?>
  </div>
</article>
