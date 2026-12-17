```mermaid
usecase-beta
    direction LR

    actor E("Étudiant (connecté)")

    systemBoundary users["Utilisateurs"]
    UC1("Modifier son compte (pseudo, e-mail, mot de passe)")
    UC2("Supprimer son compte")
    UC3("Consulter sa progression sur un cours")
    UC4("Consulter sa note de test")
    UC5("Consulter sa note d'examen")
    X1("Confirmer avec le mot de passe actuel")
    end

    E -- UC1
    E -- UC2
    E -- UC3
    E -- UC4
    E -- UC5

    UC1 ..> : include X1
    UC2 ..> : include X1
```