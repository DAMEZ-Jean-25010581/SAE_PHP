```mermaid
usecase-beta
    direction LR

    actor E("Étudiant (connecté)")

    systemBoundary learn["Apprentissage"]
    UC1("Accéder à un module")
    UC2("Consulter un cours")
    UC3("Consulter une synthèse")
    UC4("Passer une démo")
    UC5("Passer un test")
    UC6("Passer un examen")
    UC7("Consulter la correction d'un examen")

    X1("Marquer le cours comme lu")
    X2("Vérifier les prérequis d'accès")
    X3("Soumettre une réponse à un test")
    X4("Soumettre une réponse à un examen")
    X5("Corriger et enregistrer le score")
    X6("Mettre à jour points et progression")
    X7("Enregistrer la tentative comme incomplète")
    end

    E -- UC1
    E -- UC2
    E -- UC3
    E -- UC4
    E -- UC5
    E -- UC6
    E -- UC7

    %% Contenu pédagogique
    UC2 ..> : include X2
    UC3 ..> : include X2
    X1 ..> : extend UC2
    UC4 ..> : extend UC2

    %% Tests
    UC5 ..> : include X2
    UC5 ..> : include X3
    UC5 ..> : include X5
    X7 ..> : extend UC5

    %% Examens
    UC6 ..> : include X2
    UC6 ..> : include X4
    UC6 ..> : include X5
    UC6 ..> : include X6
    X7 ..> : extend UC6
    UC7 ..> : extend UC6
```