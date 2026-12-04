<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Meetup
{
    /**
     * @param list<Ambassador> $hosts Ambassadors who organised the meetup.
     * @param list<Ambassador> $speakers Ambassadors who gave a talk as a guest.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $title,
        public readonly string $location,
        public readonly string $city,
        public readonly ?string $image,
        public readonly ?string $lumaUrl,
        public readonly DateTimeImmutable $startsAt,
        public readonly ?DateTimeImmutable $endsAt,
        public readonly string $summary,
        public readonly array $hosts = [],
        public readonly array $speakers = [],
    ) {
    }

    /**
     * @param array<string, mixed> $row
     * @param list<Ambassador> $hosts
     * @param list<Ambassador> $speakers
     */
    public static function fromRow(array $row, array $hosts = [], array $speakers = []): self
    {
        $lumaUrl = trim((string) ($row['luma_url'] ?? ''));
        $image = trim((string) ($row['image'] ?? ''));

        return new self(
            id: (int) $row['id'],
            slug: (string) $row['slug'],
            title: (string) $row['title'],
            location: (string) $row['location'],
            city: (string) $row['city'],
            // A plain file name only, so the value can never point outside the image folder.
            image: preg_match('/^[A-Za-z0-9][A-Za-z0-9._-]*$/', $image) === 1 ? $image : null,
            lumaUrl: preg_match('#^https?://#i', $lumaUrl) === 1 ? $lumaUrl : null,
            startsAt: new DateTimeImmutable((string) $row['starts_at']),
            endsAt: empty($row['ends_at']) ? null : new DateTimeImmutable((string) $row['ends_at']),
            summary: (string) $row['summary'],
            hosts: $hosts,
            speakers: $speakers,
        );
    }

    public function url(): string
    {
        return '/meetups/' . $this->slug;
    }

    public function imageUrl(): ?string
    {
        return $this->image === null ? null : asset('meetups/' . $this->image);
    }

    /**
     * A meetup counts as upcoming until the end of the day it takes place on.
     */
    public function isUpcoming(?DateTimeImmutable $now = null): bool
    {
        $now ??= new DateTimeImmutable();

        return $this->startsAt->format('Y-m-d') >= $now->format('Y-m-d');
    }

    /**
     * Whole days from today until the meetup; 0 on the day itself.
     */
    public function daysUntil(?DateTimeImmutable $now = null): int
    {
        $today = ($now ?? new DateTimeImmutable())->setTime(0, 0);

        return (int) $today->diff($this->startsAt->setTime(0, 0))->format('%r%a');
    }

    /**
     * "in 2 days", "tomorrow", "today".
     */
    public function countdown(?DateTimeImmutable $now = null): string
    {
        $days = $this->daysUntil($now);

        return match (true) {
            $days <= 0 => 'today',
            $days === 1 => 'tomorrow',
            $days < 14 => 'in ' . $days . ' days',
            $days < 60 => 'in ' . (int) round($days / 7) . ' weeks',
            default => 'in ' . (int) round($days / 30) . ' months',
        };
    }

    /**
     * "19:00 – 21:30" or just "19:00" when no end time is known.
     */
    public function timeRange(): string
    {
        $start = $this->startsAt->format('H:i');

        return $this->endsAt === null ? $start : $start . ' – ' . $this->endsAt->format('H:i');
    }
}
