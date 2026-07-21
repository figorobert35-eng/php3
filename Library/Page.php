<?php
// ================================================================
//  Library/Page.php
//  Responsable du rendu d'une vue dans un template.
//  Le contrôleur prépare les données → Page génère le HTML final.
// ================================================================

class Page
{
    /** Chemin vers le fichier de vue (ex: Views/Etudiant/vListe.php) */
    private string $view = '';

    /** Données transmises à la vue sous forme ['variable' => valeur] */
    private array $data = [];

    /** Définit la vue à afficher */
    public function setView(string $view): void
    {
        $this->view = $view;
    }

    /**
     * Ajoute une variable accessible dans la vue.
     * Exemple : $page->addData('etudiants', $liste)
     * → dans la vue : $etudiants est disponible
     */
    public function addData(string $var, mixed $val): void
    {
        $this->data[$var] = $val;
    }

    /**
     * Génère le HTML complet :
     *  1. Rend la vue dans $view (variable disponible dans le template)
     *  2. Inclut le template qui utilise $view
     */
    public function genererPage(): string
    {
        if (!file_exists($this->view)) {
            throw new Exception("Vue '{$this->view}' introuvable");
        }

        // Injecter les données comme variables locales
        extract($this->data);

        // Étape 1 : capturer le contenu de la vue
        ob_start();
        require $this->view;
        $view = ob_get_clean(); // $view sera disponible dans le template

        // Étape 2 : capturer le template avec $view intégré
        ob_start();
        require Default_Template;
        return ob_get_clean();
    }
}
