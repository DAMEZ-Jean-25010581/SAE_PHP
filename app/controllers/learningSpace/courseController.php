<?php

namespace SAE_PHP\controllers;

use Utils\Template;
use Includes\Database\DatabaseConnection;
use Utils\SessionHelpers;
use SAE_PHP\models\CourseModel;
use SAE_PHP\views\CourseView;
use SAE_PHP\models\SkillModel;
use PDO;


class CourseController
{
    public function execute(): void
    {
        if (!SessionHelpers::isLogin()) {
            header('Location: index.php?action=login');
            exit;
        }

        $userId = (int) $_SESSION['user']['id'];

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
            'course' => $course,
            'skills' => SkillModel::findByCourse($pdo, $courseId)
        ]);
    }

    private function markCompleted(PDO $pdo, int $userId, int $courseId): void
    {
        $stmt = $pdo->prepare('
            INSERT INTO UserCourseProgress_ (user_id, course_id, is_completed)
            VALUES (:userId, :courseId, TRUE)
            ON DUPLICATE KEY UPDATE is_completed = TRUE
        ');

        $stmt->execute([
            'userId' => $userId,
            'courseId' => $courseId,
        ]);
    }

    private function isCourseUnlocked(PDO $pdo, int $userId, int $courseId): bool
    {
        $stmt = $pdo->prepare('
            SELECT Level_.module_id, Level_.level_index, Course_.course_index
            FROM Course_
            INNER JOIN Level_ ON Level_.level_id = Course_.level_id
            WHERE Course_.course_id = :courseId
        ');
        $stmt->execute(['courseId' => $courseId]);
        $currentCourse = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($currentCourse === false) {
            return false;
        }

        $stmt = $pdo->prepare('
            SELECT UserCourseProgress_.is_completed
            FROM Course_
            INNER JOIN Level_ ON Level_.level_id = Course_.level_id
            LEFT JOIN UserCourseProgress_
                ON UserCourseProgress_.course_id = Course_.course_id
                AND UserCourseProgress_.user_id = :userId
            WHERE Level_.module_id = :moduleId
                AND (
                    Level_.level_index < :currentLevelIndex
                    OR (
                        Level_.level_index = :sameLevelIndex
                        AND Course_.course_index < :courseIndex
                    )
                )
            ORDER BY Level_.level_index DESC, Course_.course_index DESC
            LIMIT 1
        ');
        $stmt->execute([
            'userId' => $userId,
            'moduleId' => $currentCourse['module_id'],
            'currentLevelIndex' => $currentCourse['level_index'],
            'sameLevelIndex' => $currentCourse['level_index'],
            'courseIndex' => $currentCourse['course_index'],
        ]);

        $previousCourseCompletion = $stmt->fetchColumn();
        return $previousCourseCompletion === false || (bool) $previousCourseCompletion;
    }
}
