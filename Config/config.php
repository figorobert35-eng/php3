<?php
// ================================================================
//  Config/config.php
//  Constantes globales de l'application.
//  Modifier uniquement ce fichier pour changer la base de données.
// ================================================================

// ---- Base de données ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'smi2026');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- Chemins ----
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath   = str_replace(basename($scriptName), '', $scriptName);
define('BASE_URL', $basePath);

// ---- Template par défaut ----
define('Default_Template', 'Views/templates/template.php');
