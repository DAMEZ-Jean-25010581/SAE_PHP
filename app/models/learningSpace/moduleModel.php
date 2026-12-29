<?php

namespace SAE_PHP\models;

use PDO;

class ModuleModel
{
    private ?int $id;
    private string $name;
    private string $description;
    private string $tag;

    public function __construct(?int $id, string $name, string $description, string $tag){
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->tag = $tag;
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
     * Get the value of description
     */ 
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Get the value of the tag
     */ 
    public function getTag(): string
    {
        return $this->tag;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT module_id AS id, module_tag AS tag, module_name AS title, module_description AS description
             FROM Module_ ORDER BY module_id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}