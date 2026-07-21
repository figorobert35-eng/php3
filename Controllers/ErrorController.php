<?php
// ================================================================
//  Controllers/ErrorController.php
//  Affiche une page d'erreur propre pour toute Exception remontée.
// ================================================================

class ErrorController extends BaseController
{
    private Exception $exception;

    public function __construct(Exception $e)
    {
        parent::__construct();
        $this->exception = $e;
    }

    /** Affiche la vue d'erreur avec le message de l'exception */
    public function index(?int $id = null): void
    {
        $this->render('Views/Error/vError.php', [
            'errorMessage' => $this->exception->getMessage(),
        ]);
    }
}
