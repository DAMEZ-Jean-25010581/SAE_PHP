<?php
require '/app/app/includes/autoloader.php';

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator('/app/app'));
foreach ($files as $file) {
    if ($file->getExtension() !== 'php') continue;
    $code = file_get_contents($file->getPathname());
    if (!preg_match('/^(?:abstract |final )?(?:class|interface|trait)\s+(\w+)/m', $code, $c)) continue;
    preg_match('/^namespace\s+([^;]+);/m', $code, $n);
    $class = isset($n[1]) ? $n[1] . '\\' . $c[1] : $c[1];
    try {
        $found = class_exists($class) || interface_exists($class) || trait_exists($class);
    } catch (Throwable $e) {
        $found = false;
    }
    if (!$found) echo $class, '  ->  ', substr($file->getPathname(), 5), PHP_EOL;
}