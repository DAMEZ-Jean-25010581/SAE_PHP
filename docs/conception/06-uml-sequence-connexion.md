```mermaid

    sequenceDiagram

    actor V as Visiteur
    participant C as Login
    participant R as UserRepository
    participant BDD as Base de données
    participant Vue as LoginView

    V->>C: POST identifiant + mot de passe + jeton CSRF
    C->>C: lockRemaining(identifiant)

    alt jeton CSRF invalide
        C->>Vue: render(erreur "Jeton de sécurité invalide")
    else 5 échecs en moins de 15 min
        C->>Vue: render(erreur "Trop de tentatives")
    else
        C->>R: login(identifiant, mot de passe)
        R->>BDD: SELECT User_ par pseudo ou e-mail
        BDD-->>R: utilisateur (ou rien)
        R->>R: password_verify(mot de passe, hash)

        alt identifiants corrects
            R-->>C: User
            C->>C: clearAttempts(identifiant)
            C->>C: session_regenerate_id() + $_SESSION['user']
            C-->>V: redirection vers l'accueil
        else identifiants incorrects
            R-->>C: UserException
            C->>C: recordFailure(identifiant)
            C->>Vue: render(erreur "Identifiants invalides")
        end
    end

    Vue-->>V: page de connexion

```