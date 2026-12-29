<?php

namespace SAE_PHP\controllers;

use SAE_PHP\models\UserRepository;
use Includes\Database\DatabaseConnection;
use Utils\Pagination;
use Utils\SessionHelpers;
use Utils\Template;
use SAE_PHP\views\HomeView;
use SAE_PHP\models\LevelModel;
use SAE_PHP\models\SynthesisModel;
use SAE_PHP\models\ModuleModel;
use SAE_PHP\models\ExamModel;

/**
 * Page d'accueil avec le classement paginé des joueurs.
 */
class HomeController
{
    /** Nombre de joueurs affichés par page du classement. */
    private const PLAYERS_PER_PAGE = 5;

    /** Récupère la page du classement demandée et affiche l'accueil. */
    public function execute(): void
    {
        $pdo = DatabaseConnection::getInstance()->getConnection();
        $userRepository = new UserRepository(DatabaseConnection::getInstance());
        $userCount = $userRepository->countAll();

        $niveaux = [];
        foreach (LevelModel::findAll($pdo) as $row) {
            $niveaux[$row['moduleId']][] = $row;
        }

        $syntheses = [];
        foreach (SynthesisModel::findAll($pdo) as $row) {
            $syntheses[$row['moduleId']] = $row;
        }

        $evaluations = [];
        foreach (ExamModel::findAll($pdo) as $row) {
            $evaluations[$row['moduleId']] = $row;
        }

        $pagination = new Pagination(
            $userCount,
            self::PLAYERS_PER_PAGE,
            $_GET['page'] ?? 1
        );

        $players = $userRepository->findRankingPage($pagination->getPerPage(), $pagination->getOffset());

        Template::render(HomeView::class, [
            'title'      => 'CyberLab - Accueil',
            'isLoggedIn' => SessionHelpers::isLogin(),
            'players'    => $players,
            'userCount' => $userCount,
            'pagination' => $pagination,
            'modules' => ModuleModel::findAll($pdo),
            'niveaux' => $niveaux,
            'syntheses' => $syntheses,
            'evaluations' => $evaluations
        ]);
    }
}
