# Diagrammes de séquence

Issue : #302 — Analyse et modélisation (partie 3)

Ces diagrammes détaillent, étape par étape, quatre cas d'utilisation du diagramme
`05-uml-cas-utilisation.md`. Les noms des classes sont ceux de `UML-detaille.md`.
Chaque requête du navigateur passe d'abord par le routeur (`Route`), qui vérifie la méthode HTTP
et le jeton CSRF des formulaires, puis appelle le controller de la page.

## 1. Se connecter (UC5, avec l'extension « Bloquer 15 min après 5 échecs »)

```mermaid
sequenceDiagram
    autonumber
    actor V as Visiteur
    participant R as Route
    participant C as Login
    participant U as UserRepository
    participant BD as Base de données
    participant Vue as LoginView

    V->>R: envoie le formulaire (pseudo ou e-mail, mot de passe)
    R->>R: vérifie la méthode POST et le jeton CSRF
    R->>C: execute()
    C->>C: lockRemaining(identifiant)
    alt 5 échecs dans les 15 dernières minutes
        C->>Vue: render(erreur « Trop de tentatives »)
        Vue-->>V: page de connexion avec le message
    else compte non bloqué
        C->>U: login(identifiant, mot de passe)
        U->>BD: cherche l'utilisateur par pseudo ou e-mail
        BD-->>U: utilisateur (ou aucun)
        U->>U: password_verify()
        alt identifiants corrects
            U-->>C: User
            C->>C: clearAttempts(), nouvel id de session
            C-->>V: redirection vers l'accueil (connecté)
        else identifiants incorrects
            U-->>C: UserException « Identifiant ou mot de passe invalide »
            C->>C: recordFailure(identifiant)
            C->>Vue: render(erreur)
            Vue-->>V: page de connexion avec le message
        end
    end
```

Le message d'erreur est **le même** pour un mauvais mot de passe et pour un compte inconnu, pour ne
pas révéler quels comptes existent.

## 2. Réinitialiser son mot de passe (UC6, inclut « Envoyer le lien par e-mail »)

```mermaid
sequenceDiagram
    autonumber
    actor V as Visiteur
    participant R as Route
    participant F as ForgotPassword
    participant RP as ResetPassword
    participant U as UserRepository
    participant BD as Base de données
    participant M as Service e-mail

    V->>R: demande une réinitialisation (pseudo ou e-mail)
    R->>F: execute()
    F->>U: findByUsernameOrEmail(identifiant)
    U->>BD: cherche l'utilisateur
    BD-->>U: utilisateur (ou aucun)
    opt le compte existe
        F->>F: génère un jeton aléatoire, valable 15 min
        F->>U: createPasswordReset(utilisateur, hash du jeton, expiration)
        U->>BD: enregistre le hash du jeton (jamais le jeton en clair)
        F->>M: envoie le lien contenant le jeton
        M-->>V: e-mail « Réinitialisation de votre mot de passe »
    end
    F-->>V: « Si ce compte existe, un e-mail vient d'être envoyé »

    V->>R: ouvre le lien et choisit un nouveau mot de passe
    R->>RP: execute()
    RP->>U: findUserByResetToken(hash du jeton)
    U->>BD: cherche un jeton valide et non expiré
    alt jeton valide
        RP->>U: updatePassword(utilisateur, nouveau, confirmation)
        U->>U: vérifie les règles (12 à 72 caractères, majuscule, chiffre, symbole)
        U->>BD: enregistre le nouveau mot de passe haché
        RP->>U: deletePasswordReset(hash du jeton)
        RP-->>V: redirection vers la connexion « Mot de passe réinitialisé »
    else jeton absent, invalide ou expiré
        RP-->>V: « Le lien de réinitialisation est invalide ou a expiré »
    end
```

La réponse de la première étape est **identique** que le compte existe ou non.

## 3. Consulter la synthèse d'un module (UC9)

```mermaid
sequenceDiagram
    autonumber
    actor E as Étudiant
    participant R as Route
    participant C as SynthesisController
    participant MM as ModuleModel
    participant SM as SynthesisModel
    participant BD as Base de données
    participant Vue as SynthesisView

    E->>R: ouvre la synthèse d'un module
    R->>C: execute()
    alt étudiant non connecté
        C-->>E: redirection vers la connexion
    else connecté
        C->>MM: lit le module demandé
        MM->>BD: cherche le module
        BD-->>MM: module (ou aucun)
        alt module inexistant
            C-->>E: page d'erreur 404
        else module trouvé
            C->>C: isUnlocked() : les cours du module sont-ils terminés ?
            alt synthèse pas encore débloquée
                C-->>E: redirection vers le module, « Terminez les cours d'abord »
            else synthèse débloquée
                C->>SM: lit la synthèse du module
                SM->>BD: cherche la synthèse
                BD-->>SM: synthèse
                C->>Vue: render(module, synthèse)
                Vue-->>E: page de synthèse (imprimable)
            end
        end
    end
```

## 4. Passer l'évaluation finale (UC11, inclut « Corriger et enregistrer le score » et « Mettre à jour points et progression »)

```mermaid
sequenceDiagram
    autonumber
    actor E as Étudiant
    participant R as Route
    participant C as ExamController
    participant QM as ExamQuestionModel
    participant RM as UserExamResultModel
    participant UM as UserRepository
    participant BD as Base de données
    participant Vue as ExamView

    E->>R: ouvre l'évaluation d'un module
    R->>C: execute()
    C->>C: isExamUnlocked() : tous les niveaux du module validés ?
    alt évaluation verrouillée
        C-->>E: redirection vers le module, « Validez d'abord tous les niveaux »
    else évaluation ouverte
        C->>QM: lit les questions de l'examen
        QM->>BD: cherche les questions du module
        BD-->>QM: questions
        C->>Vue: render(questions)
        Vue-->>E: formulaire de l'évaluation

        E->>R: envoie ses réponses (POST + jeton CSRF)
        R->>C: execute()
        loop pour chaque question
            C->>C: checkAnswer(réponse, réponse attendue)
            C->>BD: enregistre la réponse et si elle est correcte
        end
        C->>C: computeGrade() : pourcentage de points obtenus
        C->>RM: enregistre la note de l'examen
        RM->>BD: note + réussite (75 % minimum)
        opt évaluation réussie
            C->>UM: ajoute les points et met à jour la progression
            UM->>BD: met à jour l'utilisateur
        end
        C->>Vue: render(note, correction)
        Vue-->>E: note, module validé ou non, correction
    end
```

## Lecture des diagrammes

- `->>` message envoyé (appel ou requête), `-->>` réponse.
- `alt` / `else` : un seul des cas se produit ; `opt` : étape facultative ; `loop` : répétition.
- Les numéros donnent l'ordre des étapes.
