<?php

/*
 * Chargé par PHPUnit avant les tests : on utilise l'autoloader du projet
 * (pas besoin de l'autoload de Composer pour nos classes).
 */
require_once dirname(__DIR__) . '/app/includes/autoloader.php';

// Session ouverte avant tout affichage de PHPUnit, sans cookie (pas de navigateur en test).
// Csrf et SessionHelpers la trouvent déjà démarrée.
ini_set('session.use_cookies', '0');
ini_set('session.use_only_cookies', '0');
ini_set('session.cache_limiter', '');
session_start();
