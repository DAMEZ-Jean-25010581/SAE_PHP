```mermaid

    sequenceDiagram

    actor V as Visiteur
    participant F as ForgotPassword
    participant P as ResetPassword
    participant R as UserRepository
    participant BDD as Base de données
    participant M as Service e-mail

    Note over V,M: 1. Demande du lien

    V->>F: POST pseudo ou e-mail + jeton CSRF
    F->>R: findByUsernameOrEmail(identifiant)
    R->>BDD: SELECT User_
    BDD-->>R: utilisateur (ou rien)
    R-->>F: User ou null

    opt le compte existe
        F->>F: génère un jeton aléatoire + son hash SHA-256
        F->>R: createPasswordReset(id, hash, expiration 15 min)
        R->>BDD: DELETE puis INSERT INTO PasswordReset_
        F->>M: mail(lien avec le jeton)
        M-->>V: e-mail avec le lien
    end

    F-->>V: "Si ce compte existe, un e-mail a été envoyé"

    Note over V,M: 2. Nouveau mot de passe

    V->>P: GET /reset_password?token=...
    P->>R: findUserByResetToken(hash du jeton)
    R->>BDD: SELECT User_ JOIN PasswordReset_ (jeton non expiré)
    BDD-->>R: utilisateur (ou rien)
    R-->>P: User ou null

    alt lien invalide ou expiré
        P-->>V: erreur "Le lien est invalide ou a expiré"
    else lien valide
        P-->>V: formulaire nouveau mot de passe
        V->>P: POST mot de passe + confirmation + jeton CSRF
        P->>R: updatePassword(id, mot de passe, confirmation)
        R->>BDD: UPDATE User_ (nouveau hash)
        P->>R: deletePasswordReset(hash du jeton)
        R->>BDD: DELETE FROM PasswordReset_
        P-->>V: redirection vers la connexion (mot de passe changé)
    end

```