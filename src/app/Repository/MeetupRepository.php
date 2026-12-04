<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Meetup;
use App\Model\Role;
use App\Support\Database;
use DateTimeImmutable;

final class MeetupRepository
{
    public function __construct(
        private readonly Database $database,
        private readonly AmbassadorRepository $ambassadors,
    ) {
    }

    /**
     * Meetups that are today or later, the soonest first.
     *
     * @return list<Meetup>
     */
    public function upcoming(?string $city = null): array
    {
        return $this->select(
            'm.starts_at >= :today' . ($city === null ? '' : ' AND m.city = :city'),
            ['today' => $this->today()] + ($city === null ? [] : ['city' => $city]),
            'm.starts_at ASC'
        );
    }

    /**
     * Meetups before today, the most recent first.
     *
     * @return list<Meetup>
     */
    public function past(?string $city = null, ?int $limit = null): array
    {
        return $this->select(
            'm.starts_at < :today' . ($city === null ? '' : ' AND m.city = :city'),
            ['today' => $this->today()] + ($city === null ? [] : ['city' => $city]),
            'm.starts_at DESC',
            $limit
        );
    }

    /**
     * The meetups an ambassador hosted, or spoke at as a guest, the most
     * recent first.
     *
     * @param Role::* $role
     * @return list<Meetup>
     */
    public function forAmbassador(int $ambassadorId, string $role = Role::HOST): array
    {
        return $this->select(
            'm.id IN (SELECT meetup_id FROM meetup_ambassador WHERE ambassador_id = :ambassador AND role = :role)',
            ['ambassador' => $ambassadorId, 'role' => $role],
            'm.starts_at DESC'
        );
    }

    public function findBySlug(string $slug): ?Meetup
    {
        return $this->select('m.slug = :slug', ['slug' => $slug], 'm.id ASC', 1)[0] ?? null;
    }

    /**
     * The meetups directly before and after the given one in time.
     *
     * @return array{previous: ?Meetup, next: ?Meetup}
     */
    public function neighbours(Meetup $meetup): array
    {
        // Meetups that start at the same moment are ordered by id.
        $at = $meetup->startsAt->format('Y-m-d H:i:s');
        $params = ['at' => $at, 'same' => $at, 'id' => $meetup->id];

        return [
            'previous' => $this->select(
                'm.starts_at < :at OR (m.starts_at = :same AND m.id < :id)',
                $params,
                'm.starts_at DESC, m.id DESC',
                1
            )[0] ?? null,
            'next' => $this->select(
                'm.starts_at > :at OR (m.starts_at = :same AND m.id > :id)',
                $params,
                'm.starts_at ASC, m.id ASC',
                1
            )[0] ?? null,
        ];
    }

    /**
     * Cities with their number of meetups, the most visited first.
     *
     * @return array<string, int>
     */
    public function cities(): array
    {
        $rows = $this->database->pdo()
            ->query('SELECT city, COUNT(*) AS total FROM meetups GROUP BY city ORDER BY total DESC, city ASC')
            ->fetchAll();

        return array_map('intval', array_column($rows, 'total', 'city'));
    }

    /**
     * Headline numbers for the home and about pages.
     *
     * @return array{meetups: int, cities: int, ambassadors: int, since: ?DateTimeImmutable}
     */
    public function stats(): array
    {
        $row = $this->database->pdo()->query(
            'SELECT
                (SELECT COUNT(*) FROM meetups) AS meetups,
                (SELECT COUNT(DISTINCT city) FROM meetups) AS cities,
                (SELECT COUNT(*) FROM ambassadors) AS ambassadors,
                (SELECT MIN(starts_at) FROM meetups) AS since'
        )->fetch();

        return [
            'meetups' => (int) $row['meetups'],
            'cities' => (int) $row['cities'],
            'ambassadors' => (int) $row['ambassadors'],
            'since' => $row['since'] === null ? null : new DateTimeImmutable((string) $row['since']),
        ];
    }

    /**
     * @param array<string, scalar> $params
     * @return list<Meetup>
     */
    private function select(string $where, array $params, string $orderBy, ?int $limit = null): array
    {
        $sql = "SELECT m.* FROM meetups m WHERE $where ORDER BY $orderBy"
            . ($limit === null ? '' : ' LIMIT ' . $limit);

        $statement = $this->database->pdo()->prepare($sql);
        $statement->execute($params);
        $rows = $statement->fetchAll();

        $ambassadors = $this->ambassadors->forMeetups(array_map('intval', array_column($rows, 'id')));

        return array_map(
            static fn (array $row): Meetup => Meetup::fromRow(
                $row,
                $ambassadors[(int) $row['id']]['hosts'] ?? [],
                $ambassadors[(int) $row['id']]['speakers'] ?? []
            ),
            $rows
        );
    }

    private function today(): string
    {
        return (new DateTimeImmutable())->format('Y-m-d 00:00:00');
    }
}
