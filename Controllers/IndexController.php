<?php
// ================================================================
//  Controllers/IndexController.php
//  Page d'accueil de l'application.
// ================================================================

class IndexController extends BaseController
{
    public function index(?int $id = null): void
    {
        $this->render('Views/Index/vAccueil.php');
    }
}
