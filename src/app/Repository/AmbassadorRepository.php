<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Ambassador;
use App\Model\Role;
use App\Support\Database;

final class AmbassadorRepository
{
    private const SELECT = <<<'SQL'
        SELECT a.*, (
            SELECT COUNT(*) FROM meetup_ambassador ma WHERE ma.ambassador_id = a.id AND ma.role = 'host'
        ) AS meetup_count
        FROM ambassadors a
        SQL;

    public function __construct(private readonly Database $database)
    {
    }

    /**
     * All ambassadors, the most active first.
     *
     * @return list<Ambassador>
     */
    public function all(): array
    {
        $rows = $this->database->pdo()
            ->query(self::SELECT . ' ORDER BY meetup_count DESC, a.name ASC')
            ->fetchAll();

        return array_map(Ambassador::fromRow(...), $rows);
    }

    public function findBySlug(string $slug): ?Ambassador
    {
        $statement = $this->database->pdo()->prepare(self::SELECT . ' WHERE a.slug = :slug');
        $statement->execute(['slug' => $slug]);
        $row = $statement->fetch();

        return $row === false ? null : Ambassador::fromRow($row);
    }

    /**
     * Ambassadors per meetup, split by what they did there, in the order
     * stored for that meetup.
     *
     * @param list<int> $meetupIds
     * @return array<int, array{hosts: list<Ambassador>, speakers: list<Ambassador>}>
     */
    public function forMeetups(array $meetupIds): array
    {
        if ($meetupIds === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($meetupIds), '?'));
        $statement = $this->database->pdo()->prepare(
            "SELECT ma.meetup_id, ma.role, a.*
             FROM meetup_ambassador ma
             JOIN ambassadors a ON a.id = ma.ambassador_id
             WHERE ma.meetup_id IN ($placeholders)
             ORDER BY ma.position ASC, a.name ASC"
        );
        $statement->execute($meetupIds);

        $grouped = [];
        foreach ($statement->fetchAll() as $row) {
            $grouped[(int) $row['meetup_id']] ??= ['hosts' => [], 'speakers' => []];
            $key = $row['role'] === Role::SPEAKER ? 'speakers' : 'hosts';
            $grouped[(int) $row['meetup_id']][$key][] = Ambassador::fromRow($row);
        }

        return $grouped;
    }
}
