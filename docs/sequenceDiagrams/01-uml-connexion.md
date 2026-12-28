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