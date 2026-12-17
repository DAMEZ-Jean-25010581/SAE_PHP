<?php

namespace SAE_PHP\views;

/**
 * Mise en page commune à toutes les pages (appelée par Template).
 */
class LayoutView implements ViewInterface
{
    /** @param array<string, mixed> $params */
    public function render(array $params = []): void
    {
        $title = $params['title'] ?? null;
        $content = $params['content'] ?? '';
        ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="CyberLab: AOUAD Ikram,DAMEZ Jean, DJEBIR Yasmine, SAID-BOUTABOUZI Wanis, SEBRI Tasnim">
    <link rel="icon" type="image/svg+xml" href="/_assets/images/logo/CyberLab_logo.svg">
    <?php // CSS minifié ; ?v= change à chaque modification pour forcer le navigateur à le recharger ?>
    <link rel="stylesheet" href="/_assets/styles/styles.min.css?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/_assets/styles/styles.min.css') ?: '1' ?>">
    <?php // Mode clair / sombre : chargé avant l'affichage pour éviter un flash de l'autre thème ?>
    <script src="/_assets/scripts/theme.js?v=<?= @filemtime(dirname(__DIR__, 2) . '/public/_assets/scripts/theme.js') ?: '1' ?>"></script>
    <title><?= htmlspecialchars($title ?? 'CyberLab') ?></title>
    <meta name="description" content="CyberLab est une plateforme pour apprendre la cybersécurité par la pratique, avec des niveaux progressifs.">

     <!-- TWITTER META TAGS -->
    
    <meta name="twitter:title" content="placeholderNAME-PAGE">
    <meta name="twitter:description" content="découvrez l'univers de la cybersécurité avec Cyberlab">
    <meta name="twitter:image" content="placeholder">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:domain" content="cyberlab.alwaysdata.net">
    <meta name="twitter:url" content="https://cyberlab.alwaysdata.net/">
    <meta name="twitter:image:alt" content="CyberLab website image">
    <!-- END -->

    <!-- FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Aldrich&family=Audiowide&family=Chakra+Petch:wght@200;300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- NAVIGATION BAR -->
    <header>
        <input type="checkbox" id="menu-checkbox" class="menu-checkbox" aria-label="Ouvrir le menu">
        <label for="menu-checkbox" class="menu-toggle">
            <span class="menu-toggle-bar"></span>
            <span class="menu-toggle-bar"></span>
            <span class="menu-toggle-bar"></span>
        </label>
        <nav>
            <ul>
                <li class="header-links">
                    <ul>
                        <li><a href="/"><img class="logo logo-dark" src="/_assets/images/logo/CyberLab_logo.svg" alt="CyberLab Logo"><img class="logo logo-light" src="/_assets/images/logo/CyberLab_logo_light.svg" alt="CyberLab Logo"></a></li>
                        <li><a class="header-link" href="/#levels">NIVEAUX</a></li>
                        <li><a class="header-link" href="index.php?action=modules">MODULES</a></li>
                        <li><a class="header-link" href="/#ranking">CLASSEMENT</a></li>
                        <li><a class="header-link" href="index.php?action=a-propos">A PROPOS</a></li>
                        <li><a class="header-link" href="index.php?action=contact">CONTACT</a></li>
                    </ul>
                </li>

                <li><button id="mode-toggle" type="button" aria-label="Passer en mode clair" title="Passer en mode clair"><img src="/_assets/images/icons/Light_mode_icon.svg" alt="Passer en mode clair"></button></li>
                <?php if (\Utils\SessionHelpers::isLogin()): ?>
                    <li>
                        <span class="user-greeting">
                            <?= htmlspecialchars($_SESSION['user']['username'] ?? $_SESSION['user']['name'] ?? 'Utilisateur'); ?>
                        </span>
                    </li>
                    <li>
                        <a href="index.php?action=account" class="btn">MON COMPTE</a>
                    </li>
                    <li>
                        <form action="/index.php?action=logout" method="post">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(\Utils\Csrf::generateToken(), ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn">DÉCONNEXION</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="/index.php?action=login" class="btn">SE CONNECTER</a>
                    </li>
                    <li>
                        <a href="/index.php?action=register" class="btn">S'INSCRIRE</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <?= $content ?>
    </main>

    <!-- FOOTER -->
    <footer>
        <ul>
            <li><span>© 2026 CyberLab</span></li>
            <li><span><a href="index.php?action=plan-site">Plan du site</a></span></li>
            <li><span><a href="index.php?action=mentions-legales">Mentions légales</a></span></li>
        </ul>
    </footer>
</body>
</html>
<?php
    }
}
