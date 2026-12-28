```mermaid
usecase-beta
    direction LR

    actor V("Visiteur")
    actor E("Étudiant (connecté)")
    actor M("Service e-mail")

    systemBoundary auth["Authentification"]
    UC1("S'inscrire")
    UC2("Se connecter")
    UC3("Réinitialiser son mot de passe")
    UC4("Se déconnecter")
    X1("Bloquer 15 min après 5 échecs")
    X2("Envoyer le lien par e-mail")
    end

    E --|> V

    V -- UC1
    V -- UC2
    V -- UC3
    E -- UC4

    X1 ..> : extend UC2
    UC3 ..> : include X2
    X2 -- M
```