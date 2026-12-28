<?php

namespace SAE_PHP\models;

use PDO;

class ModuleModel
{
    private ?int $id;
    private string $name;
    private string $description;
    private PDO $pdo;

    public function __construct(PDO $pdo, ?int $id, string $name, string $description){
        $this->pdo = $pdo;
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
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
     * Set the value of name
     *
     * @return  self
     */ 
    public function setName($name)
    {
        $this->name = $name;
        return $this;
    }

    /**
     * Get the value of description
     */ 
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Set the value of description
     *
     * @return  self
     */ 
    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }

    public function findAll()
    {
        $stmt = $this->pdo->query('SELECT * FROM Module');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}