```mermaid

    sequenceDiagram

    actor E as Étudiant
    participant C as AssessmentController
    participant M as AssessmentModel
    participant BDD as Base de données
    participant Vue as AssessmentView

    E->>C: GET évaluation finale du module (module_id)

    alt pas connecté
        C-->>E: redirection vers la connexion
    else connecté
        C->>M: getExam(module_id)
        M->>BDD: SELECT Exam_, ExamQuestion_
        BDD-->>M: questions
        M-->>C: examen (sans les réponses attendues)
        C->>Vue: render(questions)
        Vue-->>E: questions à réponse libre

        E->>C: POST réponses écrites + jeton CSRF

        alt jeton CSRF invalide
            C->>Vue: render(erreur "Jeton de sécurité invalide")
            Vue-->>E: examen avec le message d'erreur
        else
            loop pour chaque question
                C->>M: checkAnswer(question_id, réponse)
                M->>BDD: SELECT expected_answer
                BDD-->>M: réponse attendue
                M->>M: compare avec la réponse de l'étudiant
                M->>BDD: INSERT INTO UserExamAnswer_ (is_correct)
            end

            C->>M: computeGrade(user_id, exam_id)
            M->>BDD: INSERT ou UPDATE UserExamResult_ (grade, is_completed)
            M-->>C: note

            alt module validé
                C->>M: updateUserProgress(user_id)
                M->>BDD: UPDATE User_ (total_points, progress)
                C->>Vue: render(module validé, points gagnés)
            else module non validé
                C->>Vue: render(évaluation ratée, peut la repasser)
            end
            Vue-->>E: résultat de l'évaluation
        end
    end

```