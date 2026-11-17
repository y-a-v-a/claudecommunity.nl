<?php

declare(strict_types=1);

use App\Ascii\Poster;
use App\Model\Meetup;

/**
 * The picture of a meetup: its own image, or a generated poster.
 *
 * @var Meetup $meetup
 * @var bool $eager Load the image immediately (for the first picture on a page).
 */

$eager ??= false;

?>
<?php if ($meetup->imageUrl() !== null): ?>
<img src="<?= e($meetup->imageUrl()) ?>" alt="Slide from the talks at <?= e($meetup->title) ?>" width="1280" height="800" loading="<?= $eager ? 'eager' : 'lazy' ?>" decoding="async">
<?php else: ?>
<?= Poster::svg($meetup) ?>
<?php endif; ?>
