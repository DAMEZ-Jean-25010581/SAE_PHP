<?php

namespace SAE_PHP\controllers;

use Utils\Template;
use Includes\Database\DatabaseConnection;
use Utils\SessionHelpers;
use SAE_PHP\models\CourseModel;
use SAE_PHP\views\CourseView;


class CourseController
{
    public function execute(): void
    {
        if (!SessionHelpers::isLogin()) {
            header('Location: index.php?action=login');
            exit;
        }

        $pdo = DatabaseConnection::getInstance()->getConnection();
        $courseId = (int) ($_GET['id'] ?? 0);
        $course = CourseModel::findById($pdo, $courseId);

        if ($course === null){
            http_response_code(404);
            (new ErrorController())->execute();
            return;
        }

        Template::render(CourseView::class, [
            'title'      => 'CyberLab - ' . $course['name'],
            'course' => $course
        ]);
    }
}