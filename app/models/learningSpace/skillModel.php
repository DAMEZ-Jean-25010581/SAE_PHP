<?php

namespace SAE_PHP\models;

use PDO;

class SkillModel
{
    private ?int $id;
    private string $name;
    private string $icon;

    public function __construct(?int $id, string $name, string $icon){
        $this->id = $id;
        $this->name = $name;
        $this->icon = $icon;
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

    /**
     * Get the value of index
     */ 
    public function getIcon()
    {
        return $this->icon;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('
        SELECT skill_id AS id, skill_name AS name, skill_icon AS icon FROM Skill_
        ORDER BY skill_id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByCourse(PDO $pdo, int $courseId): array
    {
        $stmt = $pdo->prepare('
        SELECT Skill_.skill_id AS id, skill_name AS name, skill_icon AS icon FROM Skill_
        INNER JOIN CourseSkill_
        ON Skill_.skill_id = CourseSkill_.skill_id
        WHERE CourseSkill_.course_id = :courseId
        ORDER BY Skill_.skill_id;');
        $stmt->execute(['courseId' => $courseId]);
        return $stmt->fetchAll();
    }
}