<?php

namespace SAE_PHP\models;

use PDO;

class synthesisModel {
    private ?int $id;
    private string $name;
    private string $content;
    private int $moduleId;

    public function __construct(?int $id, string $name, string $content, int $moduleId){
        $this->id = $id;
        $this->name = $name;
        $this->content = $content;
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
     * Get the value of content
     */ 
    public function getContent()
    {
        return $this->content;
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
        SELECT Module_.module_id moduleId, Synthesis_.synthesis_name name FROM Module_
        INNER JOIN Synthesis_ ON
        Module_.module_id = Synthesis_.module_id
        ORDER BY Module_.module_id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
