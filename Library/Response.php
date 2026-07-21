<?php
// ================================================================
//  Library/Response.php
//  Envoie la réponse HTTP au navigateur.
//  Le contrôleur appelle send() ou redirect() en fin d'action.
// ================================================================

class Response
{
    /**
     * Génère et envoie la page HTML au navigateur.
     * Utilise die() pour stopper toute exécution ultérieure.
     */
    public function send(Page $page): void
    {
        die($page->genererPage());
    }

    /**
     * Redirige vers une autre URL et stoppe l'exécution.
     * Exemple : $response->redirect(urlFor('Salle', 'index'))
     */
    public function redirect(string $location): void
    {
        header('Location: ' . $location);
        exit;
    }
}
