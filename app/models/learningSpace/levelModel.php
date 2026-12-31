<?php

namespace SAE_PHP\models;

use PDO;

class LevelModel
{
    private ?int $id;
    private string $name;
    private int $index;
    private int $moduleId;

    public function __construct(?int $id, string $name, int $index, int $moduleId){
        $this->id = $id;
        $this->name = $name;
        $this->index = $index;
        $this->moduleId = $moduleId;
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
    public function getIndex()
    {
        return $this->index;
    }

    /**
     * Get the value of moduleId
     */ 
    public function getModuleId()
    {
        return $this->moduleId;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('
        SELECT Module_.module_id moduleId, module_name module, level_name level, course_name course, test_name test FROM Module_
        INNER JOIN Level_
        ON Level_.module_id = Module_.module_id
        LEFT JOIN Course_
        ON Course_.level_id = Level_.level_id
        LEFT JOIN Test_
        ON Test_.level_id = Level_.level_id
        ORDER BY Module_.module_id, Level_.level_index;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findPrevious(PDO $pdo, int $moduleId, int $index) : ?LevelModel
    {
        $stmt = $pdo->prepare('
        SELECT Level_.level_id AS id, level_name AS name, level_index AS index, module_id AS module FROM Level_
        WHERE module_id = :moduleId AND level_index = :index - 1;');
        $stmt->execute(['moduleId' => $moduleId, 'index' => $index]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row){
            return null;
        }
        return new LevelModel(
            $row['id'],
            $row['name'],
            $row['index'],
            $row['moduleId']
        );
    }
}