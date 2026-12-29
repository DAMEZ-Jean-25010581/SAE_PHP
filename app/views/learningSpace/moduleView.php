<?php

namespace SAE_PHP\views;

/**
 * Liste des modules de cours (ModulesController).
 */
class ModuleView implements ViewInterface
{
    /** @param array<string, mixed> $params */
    public function render(array $params = []): void
    {
        $isLoggedIn = $params['isLoggedIn'] ?? false;
        $modules = $params['modules'] ?? [];
        $niveaux = $params['niveaux'] ?? [];
        $syntheses = $params['syntheses'] ?? [];
        $evaluations = $params['evaluations'] ?? [];
        ?>
<section class="modules" aria-labelledby="modules-title">
    <h2 id="modules-title" class="subtitle">Modules</h2>
    <p class="subsubtitle">// Choisissez une faille et apprenez à l'exploiter</p>

    <?php if (empty($modules)): ?>
        <p class="pagination-info">Aucun module pour le moment.</p>
    <?php else: ?>
        <?php if (\count($modules) > 3): ?>
            <input type="checkbox" id="show-modules" class="modules-toggle">
        <?php endif; ?>
        <ul class="module-grid">
            <?php foreach ($modules as $module): ?>
                <li class="module-card">
                    <span class="module-tag" aria-hidden="true"><?= htmlspecialchars($module['tag'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3 class="rectangle-text module-title"><?= htmlspecialchars($module['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="module-description"><?= htmlspecialchars($module['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if (!$isLoggedIn): ?>
                        <p class="module-locked">
                            <a href="index.php?action=login" class="ressources">Connectez-vous pour débloquer ce module.</a>
                        </p>
                    <?php elseif (empty($niveaux[$module['id']])): ?>
                        <p class="pagination-info">Aucun niveau pour le moment.</p>
                    <?php else: ?>

                        <?php foreach ($niveaux[$module['id']] ?? [] as $niveau): ?>
                            <h4 class="module-level"><?= htmlspecialchars($niveau['level'], ENT_QUOTES, 'UTF-8') ?></h4>
                            <?php if (empty($niveau['course'])): ?>
                                <p class="pagination-info">Aucun cours pour le moment.</p>
                            <?php else: ?>
                                <a href="https://example.com" class="ressources"><?= htmlspecialchars($niveau['course'], ENT_QUOTES, 'UTF-8') ?></a>
                            <?php endif; ?>
                            <?php if (empty($niveau['test'])): ?>
                                <p class="pagination-info">Aucun test pour le moment.</p>
                            <?php else: ?>
                                <a href="https://example.com" class="ressources"><?= htmlspecialchars($niveau['test'], ENT_QUOTES, 'UTF-8') ?></a>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if (empty($syntheses[$module['id']])): ?>
                            <p class="pagination-info">Aucune synthèse pour le moment.</p>
                        <?php else: ?>
                            <a href="https://example.com" class="module-end module-synthesis"><?= htmlspecialchars($syntheses[$module['id']]['name'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php endif; ?>

                        <?php if (empty($evaluations[$module['id']])): ?>
                            <p class="pagination-info">Aucune évaluation pour le moment.</p>
                        <?php else: ?>
                            <a href="https://example.com" class="module-end"><?= htmlspecialchars($evaluations[$module['id']]['name'], ENT_QUOTES, 'UTF-8') ?></a>
                        <?php endif; ?>

                     <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if (\count($modules) > 3): ?>
            <label for="show-modules" class="btn modules-more">
                <span class="when-closed">Voir plus</span>
                <span class="when-open">Voir moins</span>
            </label>
        <?php endif; ?>
    <?php endif; ?>
</section>
<?php
    }
}
