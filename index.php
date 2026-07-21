<?php
// ================================================================
//  index.php  –  Point d'entrée unique
//  Charge la config, l'autoloader, puis route la requête.
// ================================================================

require_once 'Config/config.php';
require_once 'Library/autoload.php';
require_once 'Library/helpers.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    // ---- Routeur ------------------------------------------------
    // URL : index.php?module=Etudiant&action=detail&id=5
    $module = ucfirst($_GET['module'] ?? 'Index');
    $action = $_GET['action']         ?? 'index';
    $id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

    // Le nom du contrôleur est déduit du module
    $controllerClass = $module . 'Controller'; // ex: EtudiantController

    // Vérification que la classe existe (autoload la chargera si besoin)
    if (!class_exists($controllerClass)) {
        throw new Exception("Module « $module » introuvable. (Classe $controllerClass manquante)");
    }

    $controller = new $controllerClass();

    // Vérification que l'action est une méthode publique valide
    if (!method_exists($controller, $action)) {
        throw new Exception("Action « $action » non reconnue dans $controllerClass.");
    }

    // Exécution de l'action avec l'id (peut être null)
    $controller->$action($id);

} catch (Exception $e) {
    // Toute exception remonte ici — ErrorController affiche la page d'erreur
    $controller = new ErrorController($e);
    $controller->index();
}
