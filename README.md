# CyberLab

Plateforme web d’apprentissage de la cybersécurité : modules, niveaux, cours, tests, examens et suivi de la progression.
Projet d’équipe (SAE S3, BUT Informatique).

**Site :** https://cyberlab.alwaysdata.net

## Technologies

| Domaine | Outils |
| --- | --- |
| Back-end | **PHP 8.3**, architecture MVC, routeur et autoloader maison, PDO |
| Base de données | **SQL**, MariaDB 11 |
| Front-end | **HTML**, **CSS**, **JavaScript** |
| Scripts | **Bash** |
| Conteneurs | **Docker**, Docker Compose, Apache, Adminer |
| Qualité | PHPUnit 11, PHPStan (niveau 5), GitHub Actions, validation W3C |

## Architecture

```mermaid
flowchart LR
    N[Navigateur] --> I[public/index.php]
    I --> R[Routeur]
    R --> C[Contrôleurs]
    C --> M[Modèles]
    M -->|PDO| DB[(MariaDB)]
    C --> V[Vues]
    V --> N
```

Seul le dossier `public/` est exposé par Apache : le code de `app/` reste hors d’atteinte du navigateur.

## Environnement Docker

```mermaid
flowchart LR
    U((Développeur))
    subgraph Compose[Docker Compose]
        W[web : PHP 8.3 + Apache]
        D[(db : MariaDB 11)]
        A[adminer]
    end
    U -->|localhost:8080| W
    U -->|localhost:8081| A
    W --> D
    A --> D
```

```bash
docker compose up --build
```

- Site : http://localhost:8080
- Adminer : http://localhost:8081 (serveur `db`)

Les scripts de `database/mysql/` créent les tables au premier démarrage. Les identifiants par défaut sont réservés au développement local ; ils se changent avec un fichier `.env` (voir `.env.example`).

## Modèle de données (extrait)

```mermaid
erDiagram
    Module_ ||--o{ Level_ : contient
    Level_ ||--o{ Course_ : contient
    Level_ ||--o{ Test_ : propose
    Module_ ||--o{ Exam_ : propose
    Test_ ||--o{ TestQuestion_ : comprend
    TestQuestion_ ||--o{ TestResponse_ : offre
    Exam_ ||--o{ ExamQuestion_ : comprend
    User_ ||--o{ UserCourseProgress_ : suit
    Course_ ||--o{ UserCourseProgress_ : concerne
    User_ ||--o{ UserTestResult_ : obtient
    Test_ ||--o{ UserTestResult_ : concerne
    User_ ||--o{ UserExamResult_ : obtient
    Exam_ ||--o{ UserExamResult_ : concerne
```

## Sécurité

- Mots de passe hachés avec `password_hash` et vérifiés avec `password_verify`
- Jetons CSRF sur les formulaires d’authentification et de compte
- Requêtes préparées PDO
- Blocage de 15 minutes après 5 échecs de connexion
- Identifiant de session régénéré à la connexion
- Jeton de réinitialisation stocké haché, valable 15 minutes

```mermaid
sequenceDiagram
    actor V as Visiteur
    participant C as Contrôleur de connexion
    participant U as UserRepository
    participant BD as Base de données
    V->>C: identifiant, mot de passe, jeton CSRF
    C->>C: vérifie le jeton et le blocage
    alt jeton invalide ou compte bloqué
        C-->>V: message d’erreur
    else demande acceptée
        C->>U: login()
        U->>BD: recherche l’utilisateur
        BD-->>U: utilisateur ou aucun
        U->>U: password_verify()
        alt identifiants corrects
            C-->>V: nouvelle session et redirection
        else identifiants incorrects
            C->>C: enregistre l’échec
            C-->>V: message d’erreur
        end
    end
```

## Intégration continue

```mermaid
flowchart LR
    P[Pull request ou push sur main] --> S[Syntaxe PHP]
    P --> A[PHPStan]
    P --> C[CSS minifié à jour]
    P --> W[Pages du site et validation W3C]
    P --> T[Tests PHPUnit et couverture]
```

## Tests

Tests unitaires (PHP 8.3 et Composer requis) :

```bash
composer install
composer test:unit
```

Les tests d’intégration utilisent une base de test dédiée.

## Organisation

```text
app/        contrôleurs, modèles, vues, routes, utilitaires
public/     point d’entrée et ressources
database/   schémas SQL
tests/      tests unitaires et d’intégration
docs/       diagrammes UML détaillés
```

## Documentation UML

| Type | Contenu |
| --- | --- |
| [Cas d’utilisation](docs/useCaseDiagrams/) | Authentification, pages générales, apprentissage, utilisateurs |
| [Séquences](docs/sequenceDiagrams/) | Connexion, réinitialisation, inscription, modules, cours, synthèse, test, examen |
| [Classes de l’application](docs/classDiagrams/UML-detaille.md) | Contrôleurs, modèles et vues |
| [Classes du domaine](docs/design/01-uml-classes-donnees.md) | Objets métier et leurs liens |

## Équipe

Ikram Aouad, Jean Damez, Yasmine Djebir, Wanis Said Boutabouzi, Tasnim Sebri.
