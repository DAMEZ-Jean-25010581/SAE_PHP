```mermaid

    sequenceDiagram

    actor V as Visiteur
    participant C as Register
    participant R as UserRepository
    participant BDD as Base de données
    participant Vue as RegisterView

    V->>C: POST pseudo + e-mail + mot de passe + confirmation + jeton CSRF

    alt jeton CSRF invalide ou pseudo invalide
        C->>Vue: render(erreur)
    else
        C->>R: createUser(pseudo, e-mail, mot de passe, confirmation)
        R->>R: vérifie champs, format e-mail, domaine MX, règles du mot de passe

        R->>BDD: SELECT pseudo et e-mail existants
        BDD-->>R: résultat

        alt données invalides ou déjà utilisées
            R-->>C: UserException
            C->>Vue: render(erreur)
        else tout est valide
            R->>R: password_hash(mot de passe)
            R->>BDD: INSERT INTO User_
            BDD-->>R: ok
            R-->>C: ok
            C-->>V: redirection vers la connexion (compte créé)
        end
    end

    Vue-->>V: page d'inscription avec le message d'erreur

```