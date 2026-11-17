<?php

declare(strict_types=1);

namespace App\Model;

final class Ambassador
{
    public function __construct(
        public readonly int $id,
        public readonly string $slug,
        public readonly string $name,
        public readonly ?string $linkedinUrl,
        public readonly string $discipline,
        public readonly string $city,
        /** Number of meetups this ambassador was involved in, when it was queried. */
        public readonly ?int $meetupCount = null,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            slug: (string) $row['slug'],
            name: (string) $row['name'],
            linkedinUrl: self::safeUrl($row['linkedin_url'] ?? null),
            discipline: (string) $row['discipline'],
            city: (string) $row['city'],
            meetupCount: isset($row['meetup_count']) ? (int) $row['meetup_count'] : null,
        );
    }

    public function url(): string
    {
        return '/ambassadors/' . $this->slug;
    }

    /**
     * Up to two initials, used for the avatar tile.
     */
    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $last = count($parts) > 1 ? mb_substr((string) end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last);
    }

    public function firstName(): string
    {
        return (string) strtok($this->name, ' ');
    }

    /**
     * Only http(s) links are ever rendered as a link.
     */
    private static function safeUrl(mixed $url): ?string
    {
        $url = trim((string) $url);

        return preg_match('#^https?://#i', $url) === 1 ? $url : null;
    }
}
