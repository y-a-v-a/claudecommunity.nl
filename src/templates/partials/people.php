<?php

declare(strict_types=1);

use App\Model\Ambassador;

/**
 * Compact list of ambassadors, for example the hosts of a meetup.
 *
 * @var list<Ambassador> $ambassadors
 * @var string $label What the list is, for screen readers.
 * @var bool $linked Whether names link to the ambassador pages.
 */

$linked ??= true;
$label ??= 'Ambassadors hosting';

if ($ambassadors === []) {
    return;
}

?>
<ul class="people" aria-label="<?= e($label) ?>">
<?php foreach ($ambassadors as $ambassador): ?>
  <li class="people__item">
    <span class="avatar avatar--small" aria-hidden="true"><?= e($ambassador->initials()) ?></span>
<?php if ($linked): ?>
    <a href="<?= e($ambassador->url()) ?>"><?= e($ambassador->name) ?></a>
<?php else: ?>
    <span><?= e($ambassador->name) ?></span>
<?php endif; ?>
  </li>
<?php endforeach; ?>
</ul>
