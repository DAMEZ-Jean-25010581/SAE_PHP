# Diagramme de classes du domaine

Issue : #300 — Analyse et modélisation (partie 1)

Ce diagramme décrit les objets manipulés par CyberLab et leurs liens, indépendamment de la façon
dont ils sont stockés. Le diagramme des classes de l'application (controllers, modèles, vues) est
dans `UML-detaille.md` et les fichiers `01` à `04`.

## 1. Contenu pédagogique

Un module est découpé en niveaux, eux-mêmes découpés en cours. Chaque niveau peut se terminer par
un test (QCM), chaque module par une synthèse et un examen final (réponses libres).

```mermaid
classDiagram
    direction TB

    class Module {
        -name: String
        -description: String
    }

    class Level {
        -name: String
        -index: int
    }

    class Course {
        -name: String
        -content: String
        -exampleContent: String
        -exampleCode: String
        -exampleLanguage: Language
        -index: int
    }

    class Synthesis {
        -name: String
        -content: String
    }

    class Test {
        -name: String
    }

    class TestQuestion {
        -content: String
        -exampleContent: String
        -exampleCode: String
        -exampleLanguage: Language
        -points: int
    }

    class TestResponse {
        -content: String
        -isValid: boolean
    }

    class Exam {
        -name: String
    }

    class ExamQuestion {
        -content: String
        -exampleContent: String
        -exampleCode: String
        -exampleLanguage: Language
        -expectedAnswer: String
        -points: int
    }

    class Language {
        <<enumeration>>
        HTML
        CSS
        JAVASCRIPT
        PHP
        SQL
        PYTHON
        BASH
        JSON
    }

    Module "1" *-- "0..*" Level : contient
    Level "1" *-- "0..*" Course : contient
    Module "1" *-- "0..1" Synthesis : est résumé par
    Module "1" *-- "0..1" Exam : est évalué par
    Level "1" *-- "0..1" Test : est vérifié par
    Test "1" *-- "0..*" TestQuestion : contient
    TestQuestion "1" *-- "0..*" TestResponse : propose
    Exam "1" *-- "0..*" ExamQuestion : contient

    Course ..> Language
    TestQuestion ..> Language
    ExamQuestion ..> Language
```

## 2. Utilisateur et suivi de sa progression

Un utilisateur suit des cours, passe des tests et des examens. Les classes `CourseProgress`,
`TestResult`, `ExamResult` et `ExamAnswer` portent les informations de ces liens (cours terminé,
note obtenue, réponse donnée). Les classes marquées « voir schéma 1 » sont détaillées plus haut.

```mermaid
classDiagram
    direction LR

    class User {
        -username: String
        -email: String
        -passwordHash: String
        -totalPoints: int
        -progress: int
    }

    class PasswordReset {
        -tokenHash: String
        -expiresAt: DateTime
    }

    class CourseProgress {
        -isCompleted: boolean
    }

    class TestResult {
        -grade: int
        -isCompleted: boolean
    }

    class ExamResult {
        -grade: int
        -isCompleted: boolean
    }

    class ExamAnswer {
        -answer: String
        -isCorrect: boolean
    }

    class Course {
        <<voir schéma 1>>
    }
    class Test {
        <<voir schéma 1>>
    }
    class Exam {
        <<voir schéma 1>>
    }
    class TestResponse {
        <<voir schéma 1>>
    }
    class ExamQuestion {
        <<voir schéma 1>>
    }

    User "1" *-- "0..*" PasswordReset : demande
    User "1" -- "0..*" CourseProgress : suit
    CourseProgress "0..*" -- "1" Course
    User "1" -- "0..*" TestResult : passe
    TestResult "0..*" -- "1" Test
    User "1" -- "0..*" ExamResult : passe
    ExamResult "0..*" -- "1" Exam
    User "1" -- "0..*" ExamAnswer : répond
    ExamAnswer "0..*" -- "1" ExamQuestion
    User "0..*" -- "0..*" TestResponse : coche
```

## Lecture du diagramme

- `*--` **composition** : la partie n'existe pas sans son tout (un cours appartient à un seul
  niveau ; supprimer un module supprime ses niveaux, sa synthèse et son examen).
- `--` **association** : lien entre deux objets indépendants (un utilisateur et un cours).
- `..>` **dépendance** : la classe utilise l'énumération `Language`.
- **Multiplicités** : `1` exactement un, `0..1` au plus un, `0..*` zéro ou plusieurs.

## Règles de gestion

- Un module a **au plus une** synthèse et **au plus un** examen final.
- Un niveau a **au plus un** test.
- Les niveaux d'un module et les cours d'un niveau sont **ordonnés** (`index`).
- Le **test** d'un niveau est un QCM : l'utilisateur coche des réponses, chacune valide ou non.
- L'**examen** d'un module est en **réponse libre**, comparée à la réponse attendue.
- Un test est réussi à partir de **80 %**, un examen à partir de **75 %** (`isCompleted`).
- Une note (`grade`) est un pourcentage **de 0 à 100**.
- Supprimer un utilisateur supprime **tout son suivi** (progression, résultats, réponses).
