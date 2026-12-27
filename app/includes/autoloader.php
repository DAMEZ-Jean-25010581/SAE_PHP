<?php

spl_autoload_register(function (string $class): void {
    $rootDir = dirname(__DIR__, 2);

    $classMap = [
        'SAE_PHP\\models\\Exceptions\\UserException' => $rootDir . '/app/models/exceptions/userException.php',
        'Includes\\Database\\DatabaseConnection' => __DIR__ . '/database.php',
        'SAE_PHP\\models\\User'                  => $rootDir . '/app/models/utilisateurs/user.php',
        'SAE_PHP\\models\\UserRepository'        => $rootDir . '/app/models/utilisateurs/user.php',
    ];

    $prefixes = [
        'sae_php\\controllers\\' => $rootDir . '/app/controllers/',
        'sae_php\\views\\'       => $rootDir . '/app/views/',
        'sae_php\\models\\'      => $rootDir . '/app/models/',
        'utils\\'                => $rootDir . '/app/utils/',
        'routes\\'               => $rootDir . '/app/routes/',
    ];

    $class = ltrim($class, '\\');

    if (isset($classMap[$class])) {
        require_once $classMap[$class];
        return;
    }

    foreach ($prefixes as $prefix => $dir) {
        if (!str_starts_with(strtolower($class), $prefix)) {
            continue;
        }

        $relativePath = str_replace('\\', '/', substr($class, strlen($prefix)));
        $className = basename($relativePath);
        $snakeName = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));
        // Fichiers nommés en camelCase (forgotPassword.php), avec ou sans le suffixe
        // « Controller » (ContactController -> contact.php). Linux respecte la casse.
        $camelName = lcfirst($className);
        $shortName = lcfirst(preg_replace('/Controller$/', '', $className));

                $names = [
            $relativePath,
            $className,
            $snakeName,
            $camelName,
            $shortName,
            $shortName . 'Controller',
            $camelName . 'Model',
        ];

        $folders = [$dir];
        foreach (glob($dir . '*', GLOB_ONLYDIR) as $subFolder) {
            $folders[] = $subFolder . '/';
        }

        foreach ($folders as $folder) {
            foreach ($names as $name) {
                $file = $folder . $name . '.php';
                if (file_exists($file)) {
                    require_once $file;
                    return;
                }
            }
        }
    }
});
