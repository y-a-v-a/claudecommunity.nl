<?php

declare(strict_types=1);

/**
 * Front controller: every request that is not an existing file ends up here
 * (see .htaccess) and is routed to a controller.
 *
 * If the hosting layout differs (for example public files in public_html and
 * the rest one level up under another name), this require is the only path
 * that needs changing.
 */

use App\Controller\AmbassadorController;
use App\Controller\MeetupController;
use App\Controller\PageController;
use App\Repository\AmbassadorRepository;
use App\Repository\MeetupRepository;
use App\Support\Database;
use App\Support\NotFound;
use App\Support\Response;
use App\Support\Router;
use App\View\View;

$config = require __DIR__ . '/../app/bootstrap.php';

ini_set('display_errors', $config->isDev() ? '1' : '0');
error_reporting(E_ALL);

$view = new View($config);
$database = new Database($config);
$ambassadors = new AmbassadorRepository($database);
$meetups = new MeetupRepository($database, $ambassadors);

$pages = new PageController($view, $meetups, $ambassadors);
$meetupPages = new MeetupController($view, $meetups);
$ambassadorPages = new AmbassadorController($view, $ambassadors, $meetups);

$router = new Router();
$router->get('/', $pages->home(...));
$router->get('/about', $pages->about(...));
$router->get('/sitemap\.xml', $pages->sitemap(...));
$router->get('/meetups', $meetupPages->index(...));
$router->get('/meetups\.ics', $meetupPages->calendar(...));
$router->get('/meetups/{slug}', $meetupPages->show(...));
$router->get('/ambassadors', $ambassadorPages->index(...));
$router->get('/ambassadors/{slug}', $ambassadorPages->show(...));

// The path exactly as requested, without the query string. It is only ever
// used when it consists of plain segments (letters, digits, dot, dash,
// underscore, tilde); anything else, such as encoded characters or a double
// slash, is treated as an unknown page. That keeps odd input out of both the
// router and the redirect below.
$path = (string) strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$isPlainPath = preg_match('#^(?:/[A-Za-z0-9._~-]+)*/?$#D', $path) === 1;

// The same page should not live at two addresses: /meetups/ redirects to /meetups.
if ($isPlainPath && $path !== '/' && str_ends_with($path, '/')) {
    $query = (string) ($_SERVER['QUERY_STRING'] ?? '');
    $query = preg_match('/^[A-Za-z0-9._~=&%+-]*$/D', $query) === 1 ? $query : '';
    Response::redirect(rtrim($path, '/') . ($query === '' ? '' : '?' . $query))->send();
    exit;
}

try {
    if (!in_array($method, ['GET', 'HEAD'], true)) {
        $response = new Response('Method not allowed', 405, ['Allow' => 'GET, HEAD', 'Content-Type' => 'text/plain']);
    } elseif ($isPlainPath && ($match = $router->match($path)) !== null) {
        $response = ($match['handler'])(...$match['params']);
    } else {
        throw new NotFound();
    }
} catch (NotFound) {
    $response = $view->page('error', [
        'code' => '404',
        'heading' => 'This page wandered off',
        'message' => 'We cycled along every canal, but there is nothing at this address. It may have moved, or the link may be mistyped.',
    ], ['title' => 'Page not found'], 404);
} catch (Throwable $exception) {
    error_log((string) $exception);

    if ($config->isDev()) {
        throw $exception;
    }

    $response = $view->page('error', [
        'code' => '503',
        'heading' => 'Back in a moment',
        'message' => 'Something went wrong on our side and the site cannot show this page right now. Please try again in a little while.',
    ], ['title' => 'Temporarily unavailable'], 503);
}

$response->send();
