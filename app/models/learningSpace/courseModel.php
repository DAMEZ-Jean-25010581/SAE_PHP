<?php

namespace SAE_PHP\models;

use PDO;

enum ExampleLanguage: string
{
    case HTML = 'html';
    case CSS = 'css';
    case Javascript = 'javascript';
    case PHP = 'php';
    case SQL = 'sql';
    case Python = 'python';
    case Bash = 'bash';
    case JSON = 'json';
}

class CourseModel
{
    private ?int $id;
    private string $name;

    private string $description;
    private string $content;
    private string $exampleContent;
    private ?string $exampleCode;
    private int $index;
    private int $levelId;
    private ?ExampleLanguage $exampleLanguage = null;
    public function __construct(?int $id, string $name, string $description, string $content, string $exampleContent, ?string $exampleCode, ?ExampleLanguage $exampleLanguage, int $index, int $levelId){
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->content = $content;
        $this->exampleContent = $exampleContent;
        $this->exampleCode = $exampleCode;
        $this->exampleLanguage = $exampleLanguage;
        $this->index = $index;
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

    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Get the value of content
     */ 
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Get the value of exampleContent
     */ 
    public function getExampleContent()
    {
        return $this->exampleContent;
    }

    /**
     * Get the value of exampleCode
     */ 
    public function getExampleCode()
    {
        return $this->exampleCode;
    }

    public function getExampleLanguage()
    {
        return $this->exampleLanguage;
    }

    /**
     * Get the value of index
     */ 
    public function getIndex()
    {
        return $this->index;
    }

    /**
     * Get the value of levelId
     */ 
    public function getLevelId()
    {
        return $this->levelId;
    }

    public static function findAll($pdo): array
    {
        $stmt = $pdo->query('
         SELECT course_id id, course_name name, level_id levelId FROM Course_
         ORDER BY id;');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function countByLevel(PDO $pdo, int $levelId): int
    {
        $stmt = $pdo->prepare('
         SELECT COUNT(course_id) nbCours FROM Course_
         WHERE level_id = :levelId;');
        $stmt->execute(['levelId' => $levelId]);
        return (int) $stmt->fetchColumn();
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('
         SELECT course_name AS name, course_description AS description, course_content AS content FROM Course_
         WHERE course_id = :id;');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}