<?php

namespace SAE_PHP\controllers;

use SAE_PHP\models\UserRepository;
use Includes\Database\DatabaseConnection;
use Utils\Pagination;
use Utils\SessionHelpers;
use Utils\Template;
use SAE_PHP\views\HomeView;

/**
 * Page d'accueil avec le classement paginé des joueurs.
 */
class HomeController
{
    /** Nombre de joueurs affichés par page du classement. */
    private const PLAYERS_PER_PAGE = 5;

    private const MODULES = [
        ['tag' => 'PHISH', 'title' => 'Module 1',
         'description' => 'Wanis le best '],
        ['tag' => 'SQL', 'title' => 'Module 2',
         'description' => 'Wanis le best.'],
        ['tag' => 'IDOR', 'title' => 'Module 3',
         'description' => "Wanis le best."],
        ['tag' => 'XSS', 'title' => 'Module 4',
         'description' => 'Wanis le best.'],
        ['tag' => 'CSRF', 'title' => 'Module 5',
         'description' => "Wanis le best."],
        ['tag' => 'HASH', 'title' => 'Module 6',
         'description' => 'Wanis le best.'],
        ['tag' => 'CMD', 'title' => 'Module 7',
         'description' => "Wanis le best"],
        ['tag' => 'FILE', 'title' => 'Module 8',
         'description' => 'Wanis le best']
    ];


    /** Récupère la page du classement demandée et affiche l'accueil. */
    public function execute(): void
    {
        $userRepository = new UserRepository(DatabaseConnection::getInstance());

        $pagination = new Pagination(
            $userRepository->countAll(),
            self::PLAYERS_PER_PAGE,
            $_GET['page'] ?? 1
        );

        $players = $userRepository->findRankingPage($pagination->getPerPage(), $pagination->getOffset());

        Template::render(HomeView::class, [
            'title'      => 'CyberLab - Accueil',
            'isLoggedIn' => SessionHelpers::isLogin(),
            'players'    => $players,
            'pagination' => $pagination,
            'modules' => self::MODULES
        ]);
    }
}
