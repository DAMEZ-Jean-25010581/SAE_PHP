```mermaid

    sequenceDiagram

    actor E as Étudiant
    participant C as TestController
    participant M as TestModel
    participant BDD as Base de données
    participant Vue as TestView

    E->>C: GET test du niveau (level_id)

    alt pas connecté
        C-->>E: redirection vers la connexion
    else connecté
        C->>M: getTest(level_id)
        M->>BDD: SELECT Test_, TestQuestion_, TestResponse_
        BDD-->>M: questions et réponses possibles
        M-->>C: test (sans indiquer les bonnes réponses)
        C->>Vue: render(questions)
        Vue-->>E: QCM à remplir

        E->>C: POST réponses cochées + jeton CSRF

        alt jeton CSRF invalide
            C->>Vue: render(erreur "Jeton de sécurité invalide")
            Vue-->>E: QCM avec le message d'erreur
        else
            C->>M: saveChoices(user_id, réponses cochées)
            M->>BDD: INSERT INTO UserTestChoice_
            C->>M: computeGrade(user_id, test_id)
            M->>BDD: SELECT is_valid des réponses cochées
            BDD-->>M: réponses justes et fausses
            M->>M: calcule la note sur 100
            M->>BDD: INSERT ou UPDATE UserTestResult_ (grade, is_completed)
            M-->>C: note

            alt note >= 75
                C->>Vue: render(test réussi, niveau suivant débloqué)
            else note < 75
                C->>Vue: render(test raté, peut le repasser)
            end
            Vue-->>E: résultat avec la correction
        end
    end

```