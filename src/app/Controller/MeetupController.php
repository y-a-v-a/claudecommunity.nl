<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Meetup;
use App\Repository\MeetupRepository;
use App\Support\NotFound;
use App\Support\Response;
use App\View\View;
use DateTimeZone;

final class MeetupController
{
    public function __construct(
        private readonly View $view,
        private readonly MeetupRepository $meetups,
    ) {
    }

    public function index(): Response
    {
        $cities = $this->meetups->cities();

        // ?city=amsterdam narrows the page to one city; anything unknown shows everything.
        $city = null;
        $requested = is_string($_GET['city'] ?? null) ? slugify($_GET['city']) : '';
        foreach (array_keys($cities) as $name) {
            if ($requested !== '' && slugify($name) === $requested) {
                $city = $name;
            }
        }

        $past = $this->meetups->past($city);
        $byYear = [];
        foreach ($past as $meetup) {
            $byYear[$meetup->startsAt->format('Y')][] = $meetup;
        }

        return $this->view->page('meetups/index', [
            'upcoming' => $this->meetups->upcoming($city),
            'pastByYear' => $byYear,
            'pastCount' => count($past),
            'cities' => $cities,
            'city' => $city,
            'total' => array_sum($cities),
        ], [
            'title' => $city === null ? 'Meetups' : 'Meetups in ' . $city,
            'description' => 'Upcoming Claude Community meetups in the Netherlands, and the full track record of every edition so far.',
            'nav' => 'meetups',
            'path' => '/meetups' . ($city === null ? '' : '?city=' . slugify($city)),
        ]);
    }

    public function show(string $slug): Response
    {
        $meetup = $this->meetups->findBySlug($slug) ?? throw new NotFound();

        return $this->view->page('meetups/show', [
            'meetup' => $meetup,
            'neighbours' => $this->meetups->neighbours($meetup),
        ], [
            'title' => $meetup->title . ' · ' . $meetup->city . ', ' . $meetup->startsAt->format('j M Y'),
            'description' => mb_strimwidth($meetup->summary, 0, 200, '…'),
            'nav' => 'meetups',
            'path' => $meetup->url(),
            'image' => $meetup->imageUrl() ?? '/assets/img/social-card.png',
            'jsonLd' => $this->eventData($meetup),
        ]);
    }

    /**
     * Calendar feed with every upcoming meetup, for subscribing in a calendar app.
     */
    public function calendar(): Response
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//claudecommunity.nl//Meetups//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:Claude Community NL',
            'X-WR-TIMEZONE:Europe/Amsterdam',
        ];

        foreach ($this->meetups->upcoming() as $meetup) {
            $end = $meetup->endsAt ?? $meetup->startsAt->modify('+2 hours');
            $url = $meetup->lumaUrl ?? $this->view->absoluteUrl($meetup->url());

            array_push(
                $lines,
                'BEGIN:VEVENT',
                'UID:' . $meetup->slug . '@claudecommunity.nl',
                'DTSTAMP:' . gmdate('Ymd\THis\Z'),
                'DTSTART:' . $this->utc($meetup->startsAt),
                'DTEND:' . $this->utc($end),
                'SUMMARY:' . $this->icsText($meetup->title . ' (' . $meetup->city . ')'),
                'LOCATION:' . $this->icsText($meetup->location . ', ' . $meetup->city),
                'DESCRIPTION:' . $this->icsText($meetup->summary . "\n\n" . $url),
                'URL:' . $url,
                'END:VEVENT'
            );
        }

        $lines[] = 'END:VCALENDAR';

        return new Response(implode("\r\n", array_map($this->fold(...), $lines)) . "\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=UTF-8',
            'Content-Disposition' => 'inline; filename="claude-community-nl.ics"',
        ]);
    }

    /**
     * schema.org description of the meetup, so search engines can show it as an event.
     *
     * @return array<string, mixed>
     */
    private function eventData(Meetup $meetup): array
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => $meetup->title,
            'description' => $meetup->summary,
            'startDate' => $meetup->startsAt->format(DATE_ATOM),
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => [
                '@type' => 'Place',
                'name' => $meetup->location,
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => $meetup->city, 'addressCountry' => 'NL'],
            ],
            'organizer' => array_map(
                fn ($ambassador): array => [
                    '@type' => 'Person',
                    'name' => $ambassador->name,
                    'url' => $this->view->absoluteUrl($ambassador->url()),
                ],
                $meetup->ambassadors
            ),
            'url' => $this->view->absoluteUrl($meetup->url()),
        ];

        if ($meetup->endsAt !== null) {
            $data['endDate'] = $meetup->endsAt->format(DATE_ATOM);
        }
        if ($meetup->imageUrl() !== null) {
            $data['image'] = $this->view->absoluteUrl($meetup->imageUrl());
        }

        return $data;
    }

    private function utc(\DateTimeImmutable $time): string
    {
        return $time->setTimezone(new DateTimeZone('UTC'))->format('Ymd\THis\Z');
    }

    private function icsText(string $text): string
    {
        return str_replace(["\\", ';', ',', "\r\n", "\n"], ["\\\\", '\;', '\,', '\n', '\n'], $text);
    }

    /**
     * Calendar files limit lines to 75 bytes; longer ones continue on the next line after a space.
     */
    private function fold(string $line): string
    {
        $folded = '';
        while (strlen($line) > 74) {
            $chunk = mb_strcut($line, 0, 74);
            $folded .= $chunk . "\r\n ";
            $line = substr($line, strlen($chunk));
        }

        return $folded . $line;
    }
}
