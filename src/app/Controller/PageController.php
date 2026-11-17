<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AmbassadorRepository;
use App\Repository\MeetupRepository;
use App\Support\Response;
use App\View\View;

final class PageController
{
    public function __construct(
        private readonly View $view,
        private readonly MeetupRepository $meetups,
        private readonly AmbassadorRepository $ambassadors,
    ) {
    }

    public function home(): Response
    {
        return $this->view->page('home', [
            'upcoming' => $this->meetups->upcoming(),
            'recent' => $this->meetups->past(limit: 3),
            'ambassadors' => $this->ambassadors->all(),
            'stats' => $this->meetups->stats(),
        ], ['nav' => 'home', 'path' => '/']);
    }

    public function about(): Response
    {
        return $this->view->page('about', [
            'stats' => $this->meetups->stats(),
            'cities' => $this->meetups->cities(),
            'ambassadors' => $this->ambassadors->all(),
            'upcoming' => $this->meetups->upcoming(),
        ], [
            'title' => 'About',
            'description' => 'What the Dutch Claude community is, who runs it, what happens at a meetup and how to join in.',
            'nav' => 'about',
            'path' => '/about',
        ]);
    }

    /**
     * Every public page, for search engines.
     */
    public function sitemap(): Response
    {
        $paths = ['/', '/meetups', '/ambassadors', '/about'];
        foreach ([...$this->meetups->upcoming(), ...$this->meetups->past()] as $meetup) {
            $paths[] = $meetup->url();
        }
        foreach ($this->ambassadors->all() as $ambassador) {
            $paths[] = $ambassador->url();
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($paths as $path) {
            $xml .= '  <url><loc>' . e($this->view->absoluteUrl($path)) . '</loc></url>' . "\n";
        }

        return new Response($xml . '</urlset>' . "\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
