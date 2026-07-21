<?php
// ================================================================
//  Library/autoload.php
//  Chargement automatique des classes.
//  Cherche dans Library/, Models/, Controllers/ dans cet ordre.
//  On charge aussi les interfaces en premier.
// ================================================================

// Les interfaces doivent être disponibles avant toute classe
require_once 'Library/Interfaces.php';

spl_autoload_register(function (string $className): void {
    $paths = ['Library/', 'Models/', 'Controllers/'];
    foreach ($paths as $path) {
        $file = $path . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
