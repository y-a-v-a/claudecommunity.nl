<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

/**
 * Thrown by controllers when the requested meetup, ambassador or page does
 * not exist. The front controller turns it into the 404 page.
 */
final class NotFound extends RuntimeException
{
}
