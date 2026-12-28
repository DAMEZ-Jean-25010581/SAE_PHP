```mermaid
usecase-beta
    direction LR

    actor V("Visiteur")
    actor E("Étudiant (connecté)")

    systemBoundary arch["Architecture générale"]
    UC1("Consulter l'accueil")
    UC2("Consulter le classement")
    UC3("Consulter les pages d'information")
    UC4("Envoyer un message de contact")
    UC5("Choisir le mode clair ou sombre")
    UC6("Accéder à un module")
    end

    E --|> V

    V -- UC1
    V -- UC2
    V -- UC3
    V -- UC4
    V -- UC5
    E -- UC6
```