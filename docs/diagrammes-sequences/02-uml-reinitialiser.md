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