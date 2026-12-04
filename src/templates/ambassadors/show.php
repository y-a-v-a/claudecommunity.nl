<?php

declare(strict_types=1);

use App\Model\Ambassador;
use App\Model\Meetup;

/**
 * @var Ambassador $ambassador
 * @var list<Meetup> $meetups Meetups this ambassador hosted.
 * @var list<Meetup> $talks Meetups of other ambassadors where this one spoke.
 * @var list<string> $cities
 */

?>
<article class="detail">
  <div class="wrap">
    <p class="crumbs"><a href="/ambassadors"><span aria-hidden="true">←</span> All ambassadors</a></p>

    <header class="profile">
      <span class="avatar avatar--large" aria-hidden="true"><?= e($ambassador->initials()) ?></span>
      <div>
        <p class="meta">
          <span>Claude Community Ambassador</span>
          <span class="meta__sep" aria-hidden="true">/</span>
          <span><?= e($ambassador->city) ?></span>
        </p>
        <h1 class="detail__title"><?= e($ambassador->name) ?></h1>
        <p class="tag"><?= e($ambassador->discipline) ?></p>
      </div>
    </header>

    <div class="detail__grid">
      <section class="detail__main" aria-labelledby="their-meetups">
        <h2 id="their-meetups" class="detail__subtitle">Meetups hosted by <?= e($ambassador->firstName()) ?></h2>
<?php if ($meetups === []): ?>
        <p class="muted">No meetups yet. Watch this space.</p>
<?php else: ?>
        <?= partial('timeline', ['meetups' => $meetups]) ?>
<?php endif; ?>
<?php if ($talks !== []): ?>
        <h2 class="detail__subtitle detail__subtitle--next">Guest speaker at</h2>
        <?= partial('timeline', ['meetups' => $talks]) ?>
<?php endif; ?>
      </section>

      <aside class="panel" aria-label="About this ambassador">
        <p class="panel__title">profile</p>
        <dl class="facts facts--stacked">
          <div><dt>focus</dt><dd><?= e($ambassador->discipline) ?></dd></div>
          <div><dt>home base</dt><dd><?= e($ambassador->city) ?></dd></div>
          <div><dt>meetups hosted</dt><dd><?= e((string) count($meetups)) ?></dd></div>
<?php if ($talks !== []): ?>
          <div><dt>guest talks</dt><dd><?= e((string) count($talks)) ?></dd></div>
<?php endif; ?>
<?php if ($cities !== []): ?>
          <div><dt>seen in</dt><dd><?= e(implode(', ', $cities)) ?></dd></div>
<?php endif; ?>
        </dl>
<?php if ($ambassador->linkedinUrl !== null): ?>
        <p class="panel__actions">
          <a class="button button--quiet" href="<?= e($ambassador->linkedinUrl) ?>" rel="noopener me">Connect on LinkedIn <span aria-hidden="true">↗</span></a>
        </p>
<?php endif; ?>
      </aside>
    </div>
  </div>
</article>
