# Diagramme de classes des données (BDD)

Issue : #300 — Analyse et modélisation BDD (partie 1)
Source : `BDD/mysql/02_schema.sql` (PR #297). Les noms des classes sont ceux des tables sans le suffixe `_`
(`User_` → `User`), les attributs sont les colonnes. Le diagramme des classes de l'application
(controllers, modèles, vues) est dans `UML-detaille.md` et les fichiers `01` à `04`.

## 1. Contenu pédagogique

Un module est découpé en niveaux, eux-mêmes découpés en cours. Chaque niveau peut avoir un test (QCM),
chaque module une synthèse et un examen final (réponses libres).

```mermaid
classDiagram
    direction TB

    class Module {
        +int module_id PK
        +string module_name UNIQUE
        +string module_description
    }

    class Level {
        +int level_id PK
        +string level_name
        +int level_index ≥ 1
        +int module_id FK
    }

    class Course {
        +int course_id PK
        +string course_name
        +string course_content HTML
        +string example_content HTML
        +string example_code
        +Language example_language
        +int course_index ≥ 1
        +int level_id FK
    }

    class Synthesis {
        +int synthesis_id PK
        +string synthesis_name
        +string synthesis_content HTML
        +int module_id FK UNIQUE
    }

    class Test {
        +int test_id PK
        +string test_name
        +int level_id FK UNIQUE
    }

    class TestQuestion {
        +int question_id PK
        +string question_content
        +string example_content
        +string example_code
        +Language example_language
        +int points > 0
        +int test_id FK
    }

    class TestResponse {
        +int response_id PK
        +string response_content
        +bool is_valid
        +int question_id FK
    }

    class Exam {
        +int exam_id PK
        +string exam_name
        +int module_id FK UNIQUE
    }

    class ExamQuestion {
        +int question_id PK
        +string question_content
        +string example_content
        +string example_code
        +Language example_language
        +string expected_answer
        +int points > 0
        +int exam_id FK
    }

    class Language {
        <<enumeration>>
        html
        css
        javascript
        php
        sql
        python
        bash
        json
    }

    Module "1" *-- "0..*" Level : contient
    Level "1" *-- "0..*" Course : contient
    Module "1" *-- "0..1" Synthesis : résumé par
    Module "1" *-- "0..1" Exam : évalué par
    Level "1" *-- "0..1" Test : vérifié par
    Test "1" *-- "0..*" TestQuestion : contient
    TestQuestion "1" *-- "0..*" TestResponse : propose
    Exam "1" *-- "0..*" ExamQuestion : contient
    Course ..> Language
    TestQuestion ..> Language
    ExamQuestion ..> Language
```

## 2. Utilisateur et suivi de sa progression

Les tables `User…` relient un utilisateur au contenu : cours terminés, résultats des tests et des examens,
réponses cochées (tests) ou écrites (examens). Les classes marquées « voir schéma 1 » sont détaillées plus haut.

```mermaid
classDiagram
    direction LR

    class User {
        +int user_id PK
        +string user_name UNIQUE
        +string email UNIQUE
        +string password_hash
        +int total_points ≥ 0
        +int progress 0..100
    }

    class PasswordReset {
        +int reset_id PK
        +string token_hash UNIQUE
        +int expires_at
        +int user_id FK
    }

    class UserCourseProgress {
        +int user_id PK, FK
        +int course_id PK, FK
        +bool is_completed
    }

    class UserTestResult {
        +int user_id PK, FK
        +int test_id PK, FK
        +bool is_completed
        +int grade 0..100
    }

    class UserExamResult {
        +int user_id PK, FK
        +int exam_id PK, FK
        +bool is_completed
        +int grade 0..100
    }

    class UserTestChoice {
        +int user_id PK, FK
        +int response_id PK, FK
    }

    class UserExamAnswer {
        +int user_id PK, FK
        +int question_id PK, FK
        +string user_answer
        +bool is_correct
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
    User "1" -- "0..*" UserCourseProgress : suit
    UserCourseProgress "0..*" -- "1" Course
    User "1" -- "0..*" UserTestResult : passe
    UserTestResult "0..*" -- "1" Test
    User "1" -- "0..*" UserExamResult : passe
    UserExamResult "0..*" -- "1" Exam
    User "1" -- "0..*" UserTestChoice : coche
    UserTestChoice "0..*" -- "1" TestResponse
    User "1" -- "0..*" UserExamAnswer : répond
    UserExamAnswer "0..*" -- "1" ExamQuestion
```

Lecture : `*--` = composition (supprimer le parent supprime les enfants, `ON DELETE CASCADE`),
`--` = association, `PK` = clé primaire, `FK` = clé étrangère.

## Règles de gestion portées par le schéma

| Règle | Où dans le SQL |
|---|---|
| Un module a **au plus une** synthèse et **au plus un** examen final | `Synthesis_.module_id UNIQUE`, `Exam_.module_id UNIQUE` |
| Un niveau a **au plus un** test | `Test_.level_id UNIQUE` |
| Les niveaux d'un module et les cours d'un niveau sont **ordonnés** sans doublon | `UNIQUE (module_id, level_index)`, `UNIQUE (level_id, course_index)` |
| Le **test** d'un niveau est un QCM : chaque réponse est valide ou non | `TestResponse_.is_valid`, choix dans `UserTestChoice_` |
| L'**examen** d'un module est en **réponse libre**, comparée à la réponse attendue par le backend | `ExamQuestion_.expected_answer`, `UserExamAnswer_.is_correct` |
| Un test est réussi à partir de **80 %**, un examen à partir de **75 %** | triggers `trg_before_*_user_test_result` / `..._exam_result` (`is_completed`) |
| Une note est **entre 0 et 100**, `NULL` tant que l'utilisateur n'a pas été noté | `CHECK (grade IS NULL OR grade BETWEEN 0 AND 100)` |
| Supprimer un compte supprime **toutes** ses données de suivi (RGPD) | `ON DELETE CASCADE` sur tous les `user_id` |
| On ne stocke **jamais** un jeton de réinitialisation en clair | `PasswordReset_.token_hash` |

## Points à corriger relevés pendant la modélisation

1. **La table `ContactMessage_` disparaît.** `02_schema.sql` fait `DROP TABLE IF EXISTS ContactMessage_`
   mais ne la recrée pas. Comme Docker exécute `01` puis `02`, la table créée par `01` est supprimée et le
   formulaire de contact plante (`INSERT INTO ContactMessage_`). Idem pour `Session_` (moins grave, plus
   utilisée). → Retirer ces `DROP` de `02`, ou recréer les tables dans `02`.
2. **Types différents entre la base et le code** : `User_.progress` est un `INT` (0 à 100) mais
   `User::$progression` est un `float` dans `app/models/user.php`, et l'UML de `04` parle encore de
   `nbPoints` / `progression` alors que les colonnes sont `total_points` / `progress`.
3. **« Au moins 2 réponses par question »** (`"2..*"` dans `03-uml-espace-apprentissage.md`) et
   **« au moins un niveau par module »** (`"1..*"`) ne sont pas garantis par le SQL : à vérifier dans le
   code, ou à corriger en `0..*` dans l'UML.
4. **Contrôle inutile** : `CHECK (example_language IS NULL OR example_language IS NOT NULL)` est toujours
   vrai. Pour « un code d'exemple a forcément un langage » il faut
   `CHECK ((example_code IS NULL) = (example_language IS NULL))`.
5. **Trigger d'examen** : un examen est noté par question (`UserExamAnswer_.is_correct`), mais rien ne
   calcule `UserExamResult_.grade` : c'est au backend (ExamController) de le faire.
