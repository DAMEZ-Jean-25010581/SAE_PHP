<?php

namespace SAE_PHP\models;

use PDO;

class ExamModel
{
    private ?int $id;
    private string $name;
    private int $moduleId;

    public function __construct(?int $id, string $name, int $moduleId){
        $this->id = $id;
        $this->name = $name;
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
     * Get the value of moduleId
     */ 
    public function getModuleId()
    {
        return $this->moduleId;
    }

    public static function findAll($pdo): array
    {
         $stmt = $pdo->query('
         SELECT Module_.module_id moduleId, Exam_.exam_name name FROM Module_
         INNER JOIN Exam_ ON
         Module_.module_id = Exam_.module_id
         ORDER BY Module_.module_id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}