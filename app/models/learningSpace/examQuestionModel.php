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

class ExamQuestionModel
{
    private ?int $id;
    private string $content;
    private ?string $exampleContent;
    private ?string $exampleCode;
    private ?ExampleLanguage $exampleLanguage;
    private string $expectedAnswer;
    private int $points;
    private int $examId;
    private int $index;

    public function __construct(?int $id, string $content, ?string $exampleContent, ?string $exampleCode, ?ExampleLanguage $exampleLanguage, string $expectedAnswer, int $points, int $examId, int $index){
        $this->id=$id;
        $this->content=$content;
        $this->exampleContent=$exampleContent;
        $this->exampleCode=$exampleCode;
        $this->exampleLanguage=$exampleLanguage;
        $this->expectedAnswer=$expectedAnswer;
        $this->points=$points;
        $this->examId=$examId;
        $this->index=$index;
    }

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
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

    /**
     * Get the value of exampleLanguage
     */
    public function getExampleLanguage()
    {
        return $this->exampleLanguage;
    }

    public function getExpectedAnswer(): string
    {
        return $this->expectedAnswer;
    }

    /**
     * Get the value of points
     */
    public function getPoints()
    {
        return $this->points;
    }

    /**
     * Get the value of examId
     */
    public function getExamId()
    {
        return $this->examId;
    }

    /**
     * Get the question's position within its exam.
     */
    public function getIndex()
    {
        return $this->index;
    }

    public static function findAll(PDO $pdo): array
    {
        $stmt = $pdo->query('
            SELECT question_id AS id, question_content AS content,
                example_content AS exampleContent, example_code AS exampleCode,
                example_language AS exampleLanguage, points, exam_id AS examId,
                question_index AS questionIndex
            FROM ExamQuestion_
            ORDER BY exam_id, question_index
        ');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findFirstByExam(PDO $pdo, int $examId): ?ExamQuestionModel
    {
        $stmt = $pdo->prepare('
            SELECT question_id AS id, question_content AS content,
                example_content AS exampleContent, example_code AS exampleCode,
                example_language AS exampleLanguage, expected_answer AS expectedAnswer,
                points, exam_id AS examId, question_index AS questionIndex
            FROM ExamQuestion_
            WHERE exam_id = :examId
            ORDER BY question_index ASC
            LIMIT 1
        ');
        $stmt->execute(['examId' => $examId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }

        $exampleLanguage = $row['exampleLanguage'] === null
            ? null
            : ExampleLanguage::tryFrom($row['exampleLanguage']);

        return new ExamQuestionModel(
            (int) $row['id'],
            $row['content'],
            $row['exampleContent'],
            $row['exampleCode'],
            $exampleLanguage,
            $row['expectedAnswer'],
            (int) $row['points'],
            (int) $row['examId'],
            (int) $row['questionIndex']
        );
    }

    public static function findNext(PDO $pdo, int $examId, int $currentId): ?ExamQuestionModel
    {
        $stmt = $pdo->prepare('
            SELECT NextQuestion_.question_id AS id, NextQuestion_.question_content AS content,
                NextQuestion_.example_content AS exampleContent, NextQuestion_.example_code AS exampleCode,
                NextQuestion_.example_language AS exampleLanguage, NextQuestion_.expected_answer AS expectedAnswer,
                NextQuestion_.points AS points, NextQuestion_.exam_id AS examId, NextQuestion_.question_index AS questionIndex
            FROM ExamQuestion_ AS NextQuestion_
            INNER JOIN ExamQuestion_
            ON ExamQuestion_.exam_id = NextQuestion_.exam_id
            WHERE ExamQuestion_.exam_id = :examId
            AND ExamQuestion_.question_id = :currentId
            AND ExamQuestion_.question_index < NextQuestion_.question_index
            ORDER BY NextQuestion_.question_index ASC
            LIMIT 1;');
        $stmt->execute(['examId' => $examId, 'currentId' => $currentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row === false) {
            return null;
        }

        $exampleLanguage = $row['exampleLanguage'] === null
            ? null
            : ExampleLanguage::tryFrom($row['exampleLanguage']);

        return new ExamQuestionModel(
            (int) $row['id'],
            $row['content'],
            $row['exampleContent'],
            $row['exampleCode'],
            $exampleLanguage,
            $row['expectedAnswer'],
            (int) $row['points'],
            (int) $row['examId'],
            (int) $row['questionIndex']
        );
    }





}