<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Role;
use App\Repository\AmbassadorRepository;
use App\Repository\MeetupRepository;
use App\Support\NotFound;
use App\Support\Response;
use App\View\View;

final class AmbassadorController
{
    public function __construct(
        private readonly View $view,
        private readonly AmbassadorRepository $ambassadors,
        private readonly MeetupRepository $meetups,
    ) {
    }

    public function index(): Response
    {
        $ambassadors = $this->ambassadors->all();

        return $this->view->page('ambassadors/index', [
            'ambassadors' => $ambassadors,
            'cities' => array_values(array_unique(array_map(static fn ($a): string => $a->city, $ambassadors))),
            'disciplines' => array_values(array_unique(array_map(static fn ($a): string => $a->discipline, $ambassadors))),
        ], [
            'title' => 'Ambassadors',
            'description' => 'The volunteer Claude Community Ambassadors who organise meetups across the Netherlands.',
            'nav' => 'ambassadors',
            'path' => '/ambassadors',
        ]);
    }

    public function show(string $slug): Response
    {
        $ambassador = $this->ambassadors->findBySlug($slug) ?? throw new NotFound();
        $meetups = $this->meetups->forAmbassador($ambassador->id, Role::HOST);
        $talks = $this->meetups->forAmbassador($ambassador->id, Role::SPEAKER);

        return $this->view->page('ambassadors/show', [
            'ambassador' => $ambassador,
            'meetups' => $meetups,
            'talks' => $talks,
            'cities' => array_values(array_unique(array_map(
                static fn ($m): string => $m->city,
                [...$meetups, ...$talks]
            ))),
        ], [
            'title' => $ambassador->name . ' · Ambassador',
            'description' => $ambassador->name . ' is a Claude Community Ambassador in ' . $ambassador->city
                . ', focused on ' . $ambassador->discipline . '.',
            'nav' => 'ambassadors',
            'path' => $ambassador->url(),
        ]);
    }
}
