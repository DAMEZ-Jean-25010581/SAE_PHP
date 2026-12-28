```mermaid
sequenceDiagram
    autonumber
    actor E as Étudiant
    participant R as Route
    participant C as ExamController
    participant QM as ExamQuestionModel
    participant RM as UserExamResultModel
    participant UM as UserRepository
    participant BD as Base de données
    participant Vue as ExamView

    E->>R: ouvre l'évaluation d'un module
    R->>C: execute()
    C->>C: isExamUnlocked() : tous les niveaux du module validés ?
    alt évaluation verrouillée
        C-->>E: redirection vers le module, « Validez d'abord tous les niveaux »
    else évaluation ouverte
        C->>QM: lit les questions de l'examen
        QM->>BD: cherche les questions du module
        BD-->>QM: questions
        C->>Vue: render(questions)
        Vue-->>E: formulaire de l'évaluation

        E->>R: envoie ses réponses (POST + jeton CSRF)
        R->>C: execute()
        loop pour chaque question
            C->>C: checkAnswer(réponse, réponse attendue)
            C->>BD: enregistre la réponse et si elle est correcte
        end
        C->>C: computeGrade() : pourcentage de points obtenus
        C->>RM: enregistre la note de l'examen
        RM->>BD: note + réussite (75 % minimum)
        opt évaluation réussie
            C->>UM: ajoute les points et met à jour la progression
            UM->>BD: met à jour l'utilisateur
        end
        C->>Vue: render(note, correction)
        Vue-->>E: note, module validé ou non, correction
    end
```