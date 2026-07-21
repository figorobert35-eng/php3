<?php
// ================================================================
//  Library/BaseController.php
//  Classe abstraite parente de tous les contrôleurs.
//  Fournit $page et $response prêts à l'emploi.
//  Chaque contrôleur enfant DOIT implémenter index().
// ================================================================

abstract class BaseController implements IController
{
    /** Objet Page utilisé pour passer les données aux vues */
    protected Page $page;

    /** Objet Response pour envoyer la réponse ou rediriger */
    protected Response $response;

    public function __construct()
    {
        $this->page     = new Page();
        $this->response = new Response();
    }

    /**
     * Méthode utilitaire : prépare et envoie une vue en une seule ligne.
     * Exemple : $this->render('Views/Etudiant/vListe.php', ['etudiants' => $liste])
     */
    protected function render(string $view, array $data = []): void
    {
        $this->page->setView($view);
        foreach ($data as $key => $val) {
            $this->page->addData($key, $val);
        }
        $this->response->send($this->page);
    }

    /**
     * Raccourci pour rediriger vers une URL construite par urlFor().
     * Exemple : $this->redirectTo('Salle', 'index')
     */
    protected function redirectTo(string $module, string $action, ?int $id = null): void
    {
        $this->response->redirect(urlFor($module, $action, $id));
    }
}
