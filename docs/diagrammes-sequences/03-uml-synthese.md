```mermaid
sequenceDiagram
    autonumber
    actor E as Étudiant
    participant R as Route
    participant C as SynthesisController
    participant MM as ModuleModel
    participant SM as SynthesisModel
    participant BD as Base de données
    participant Vue as SynthesisView

    E->>R: ouvre la synthèse d'un module
    R->>C: execute()
    alt étudiant non connecté
        C-->>E: redirection vers la connexion
    else connecté
        C->>MM: lit le module demandé
        MM->>BD: cherche le module
        BD-->>MM: module (ou aucun)
        alt module inexistant
            C-->>E: page d'erreur 404
        else module trouvé
            C->>C: isUnlocked() : les cours du module sont-ils terminés ?
            alt synthèse pas encore débloquée
                C-->>E: redirection vers le module, « Terminez les cours d'abord »
            else synthèse débloquée
                C->>SM: lit la synthèse du module
                SM->>BD: cherche la synthèse
                BD-->>SM: synthèse
                C->>Vue: render(module, synthèse)
                Vue-->>E: page de synthèse (imprimable)
            end
        end
    end
```