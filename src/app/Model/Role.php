<?php

declare(strict_types=1);

namespace App\Model;

/**
 * What an ambassador did at a meetup (meetup_ambassador.role).
 */
final class Role
{
    /** Organised or co-organised the meetup. */
    public const HOST = 'host';

    /** Gave a talk at a meetup that another ambassador organised. */
    public const SPEAKER = 'speaker';
}
