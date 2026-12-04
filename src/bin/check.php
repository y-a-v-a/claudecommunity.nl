<?php

declare(strict_types=1);

/**
 * Smoke test: request every page from the running site and check the answers.
 *
 *   php bin/check.php [base-url]
 *
 * The base URL defaults to http://localhost, which is the site itself when
 * this runs inside the web container (see `make check`).
 */

use App\Repository\AmbassadorRepository;
use App\Repository\MeetupRepository;
use App\Support\Database;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/../app/bootstrap.php';
$base = rtrim($argv[1] ?? 'http://localhost', '/');

$database = new Database($config);
$ambassadors = new AmbassadorRepository($database);
$meetups = new MeetupRepository($database, $ambassadors);

/** Path => [expected status, text that must appear in the body]. */
$expectations = [
    '/' => [200, 'Claude Community'],
    '/meetups' => [200, 'Track record'],
    '/ambassadors' => [200, 'Ambassadors'],
    '/about' => [200, 'How to join in'],
    '/meetups.ics' => [200, 'BEGIN:VCALENDAR'],
    '/sitemap.xml' => [200, '<urlset'],
    '/robots.txt' => [200, 'Sitemap:'],
    '/assets/css/site.css' => [200, '--clay'],
    '/meetups/' => [301, ''],
    '/this-page-does-not-exist' => [404, 'wandered off'],
    '/meetups/no-such-meetup' => [404, 'wandered off'],
    '/ambassadors/no-such-person' => [404, 'wandered off'],
    // Odd paths must never be routed or echoed into a redirect.
    '/%5Cevil.example/' => [404, 'wandered off'],
    // Some proxies (the one at oni.nl, for example) collapse the double slash
    // before the site sees it, which turns this into an ordinary trailing-slash
    // redirect. Either answer is fine, as long as a redirect stays on the site
    // (checked for every redirect below).
    '//evil.example/' => [[404, 301], ''],
    '/meetups%0A' => [404, 'wandered off'],
    '/assets' => [404, 'wandered off'],
];

foreach ([...$meetups->upcoming(), ...$meetups->past()] as $meetup) {
    $expectations[$meetup->url()] = [200, e($meetup->title)];
    if ($meetup->image !== null) {
        $expectations['/assets/meetups/' . $meetup->image] = [200, ''];
    }
}
foreach (array_keys($meetups->cities()) as $city) {
    $expectations['/meetups?city=' . slugify($city)] = [200, e($city)];
}
foreach ($ambassadors->all() as $ambassador) {
    $expectations[$ambassador->url()] = [200, e($ambassador->name)];
}

$failures = 0;
foreach ($expectations as $path => [$status, $needle]) {
    $context = stream_context_create(['http' => ['ignore_errors' => true, 'follow_location' => 0, 'timeout' => 10]]);
    $body = @file_get_contents($base . $path, false, $context);
    $headers = function_exists('http_get_last_response_headers')
        ? (http_get_last_response_headers() ?? [])
        : ($http_response_header ?? []);
    preg_match('#^HTTP/\S+ (\d{3})#', $headers[0] ?? '', $matches);
    $actual = (int) ($matches[1] ?? 0);
    $location = null;
    foreach ($headers as $header) {
        if (stripos($header, 'Location:') === 0) {
            $location = trim(substr($header, 9));
        }
    }

    $problem = match (true) {
        $body === false => 'no response',
        !in_array($actual, (array) $status, true) => "status $actual, expected " . implode(' or ', (array) $status),
        $location !== null && preg_match('#^/(?![/\\\\])#', $location) !== 1 => "redirect leaves the site: $location",
        $needle !== '' && !str_contains($body, $needle) => "missing text \"$needle\"",
        preg_match('#<b>(Warning|Notice|Deprecated|Fatal error)</b>#', $body) === 1 => 'PHP error in output',
        default => null,
    };

    if ($problem !== null) {
        $failures++;
    }
    printf("  %s  %s%s\n", $problem === null ? 'ok  ' : 'FAIL', $path, $problem === null ? '' : '  (' . $problem . ')');
}

printf("\n%d checked, %d failed\n", count($expectations), $failures);
exit($failures === 0 ? 0 : 1);
