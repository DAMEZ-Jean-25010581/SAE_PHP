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
        $modules = $params['modules'] ?? [];
        $niveaux = $params['niveaux'] ?? [];
        ?>
<section class="modules" aria-labelledby="modules-title">
    <h2 id="modules-title" class="subtitle">Modules</h2>
    <p class="subsubtitle">// Choisissez une faille et apprenez à l'exploiter</p>

    <?php if (empty($modules)): ?>
        <p class="pagination-info">Aucun module pour le moment.</p>
    <?php else: ?>
        <ul class="module-grid">
            <?php foreach ($modules as $module): ?>
                <li class="module-card">
                    <span class="module-tag" aria-hidden="true"><?= htmlspecialchars($module['tag'], ENT_QUOTES, 'UTF-8') ?></span>
                    <h3 class="rectangle-text module-title"><?= htmlspecialchars($module['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="module-description"><?= htmlspecialchars($module['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if (empty($niveaux[$module['id']])): ?>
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
                     <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php
    }
}
