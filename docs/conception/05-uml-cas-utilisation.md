```mermaid

    flowchart LR

    V["Visiteur"]
    E["Étudiant (connecté)"]
    M["Service e-mail"]

    E ==>|"hérite de"| V

    subgraph CyberLab
        UC1(["Consulter l'accueil et le classement"])
        UC2(["Consulter les pages d'information"])
        UC3(["Envoyer un message de contact"])
        UC4(["S'inscrire"])
        UC5(["Se connecter"])
        UC6(["Réinitialiser son mot de passe"])

        UC7(["Consulter les modules"])
        UC8(["Lire un cours"])
        UC9(["Consulter la synthèse d'un module"])
        UC10(["Passer un test (QCM)"])
        UC11(["Passer l'évaluation finale"])
        UC12(["Consulter son historique d'évaluations"])
        UC13(["Modifier son compte (pseudo, e-mail, mot de passe)"])
        UC14(["Supprimer son compte"])
        UC15(["Se déconnecter"])

        X1(["Bloquer 15 min après 5 échecs"])
        X2(["Envoyer le lien par e-mail"])
        X3(["Marquer le cours comme lu"])
        X4(["Corriger et enregistrer le score"])
        X5(["Mettre à jour points et progression"])
        X6(["Confirmer avec le mot de passe actuel"])
    end

    V --- UC1
    V --- UC2
    V --- UC3
    V --- UC4
    V --- UC5
    V --- UC6

    E --- UC7
    E --- UC8
    E --- UC9
    E --- UC10
    E --- UC11
    E --- UC12
    E --- UC13
    E --- UC14
    E --- UC15

    UC5 ~~~ X1
    X1 -.->|"«extend»"| UC5
    UC6 -.->|"«include»"| X2
    X2 --- M
    UC8 ~~~ X3
    X3 -.->|"«extend»"| UC8
    UC10 -.->|"«include»"| X4
    UC11 -.->|"«include»"| X4
    UC11 -.->|"«include»"| X5
    UC13 -.->|"«include»"| X6
    UC14 -.->|"«include»"| X6

```