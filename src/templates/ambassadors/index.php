<?php

declare(strict_types=1);

use App\Model\Ambassador;

/**
 * @var list<Ambassador> $ambassadors
 * @var list<string> $cities
 * @var list<string> $disciplines
 */

?>
<?= partial('page-head', [
    'word' => 'AMBASSADORS',
    'title' => 'Ambassadors',
    'lead' => 'Claude Community Ambassadors are volunteers who bring people together around Claude. '
        . 'They find the venues, line up the speakers and make sure there is something to drink afterwards.',
]) ?>

<section class="section section--tight" aria-label="All ambassadors">
  <div class="wrap">
<?php if ($ambassadors === []): ?>
    <p class="muted">No ambassadors are listed yet.</p>
<?php else: ?>
    <p class="summary-line">
      <?= e(plural(count($ambassadors), 'ambassador')) ?>
      <span class="meta__sep" aria-hidden="true">/</span>
      <?= e(implode(', ', $cities)) ?>
      <span class="meta__sep" aria-hidden="true">/</span>
      <?= e(implode(', ', $disciplines)) ?>
    </p>
    <div class="ambassador-grid">
<?php foreach ($ambassadors as $ambassador): ?>
      <?= partial('ambassador-card', ['ambassador' => $ambassador, 'heading' => 'h2']) ?>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</section>

<section class="section section--last">
  <div class="wrap">
    <div class="callout">
      <div>
        <h2 class="callout__title">Organising Claude meetups somewhere else in the Netherlands?</h2>
        <p>
          This site is meant for every ambassador in the country. Get in touch with one of the
          people above and your city and meetups can be listed here too.
        </p>
      </div>
      <a class="button" href="/about#join-in">How to join in <span aria-hidden="true">→</span></a>
    </div>
  </div>
</section>
