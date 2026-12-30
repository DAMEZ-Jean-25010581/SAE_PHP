<?php

namespace SAE_PHP\models;

use PDO;

class AchievementModel
{
    private ?int $id;
    private string $name;

    public function __construct(?int $id, string $name){
        $this->id=$id;
        $this->name=$name;
    }

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of name
     */ 
    public function getName()
    {
        return $this->name;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('
        SELECT achievement_id AS id, achievement_name AS name FROM Achievement_
        ORDER BY achievement_id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByUser(PDO $pdo, int $userId): array
    {
        $stmt = $pdo->prepare('
        SELECT Achievement_.achievement_id AS id, achievement_name AS name FROM Achievement_
        INNER JOIN UserAchievement_
        ON UserAchievement_.achievement_id = Achievement_.achievement_id
        WHERE UserAchievement_.user_id = :userId
        ORDER BY Achievement_.achievement_id;');
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetchAll();
    }

    public static function unlock(PDO $pdo, int $userId, int $achievementId): void
    {
        $stmt = $pdo->prepare('
        INSERT IGNORE INTO UserAchievement_ (user_id, achievement_id) VALUES
        (:userId, :achievementId);');
        $stmt->execute(['userId' => $userId, 'achievementId' => $achievementId]);
    }
}
