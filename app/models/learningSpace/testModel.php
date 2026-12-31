<?php

namespace SAE_PHP\models;

use PDO;

class TestModel {
    private ?int $id;
    private string $name;
    private int $levelId;

    public function __construct(?int $id, string $name, int $levelId){
        $this->id=$id;
        $this->name=$name;
        $this->levelId = $levelId;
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
     * Get the value of levelId
     */ 
    public function getLevelId()
    {
        return $this->levelId;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('
        SELECT test_id AS id, test_name AS name, level_id AS levelId FROM Test_
        ORDER BY test_id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}