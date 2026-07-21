<?php
// ================================================================
//  Controllers/SalleController.php
//  CRUD pour les salles + liste des réservations par salle.
// ================================================================

class SalleController extends BaseController
{
    private SalleManager       $manager;
    private ReservationManager $reservationManager;

    public function __construct()
    {
        parent::__construct();
        $this->manager            = new SalleManager();
        $this->reservationManager = new ReservationManager();
    }

    public function index(?int $id = null): void
    {
        $this->render('Views/Salle/vListe.php', ['salles' => $this->manager->findAll()]);
    }

    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id salle manquant.");
        $salle = $this->manager->findOne($id);
        if (!$salle) throw new Exception("Salle #$id introuvable.");
        $this->render('Views/Salle/vDetail.php', [
            'salle'        => $salle,
            'reservations' => $this->reservationManager->findBySalle($id),
        ]);
    }

    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Salle/vForm.php', ['salle' => null, 'modeEdit' => false]);
    }

    public function creer(?int $id = null): void
    {
        $this->manager->save([
            'Intitule' => trim($_POST['Intitule'] ?? ''),
            'Capacite' => (int)($_POST['Capacite'] ?? 0),
        ]);
        $this->redirectTo('Salle', 'index');
    }

    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id salle manquant.");
        $salle = $this->manager->findOne($id);
        if (!$salle) throw new Exception("Salle #$id introuvable.");
        $this->render('Views/Salle/vForm.php', ['salle' => $salle, 'modeEdit' => true]);
    }

    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id salle manquant.");
        $this->manager->save([
            'id'       => $id,
            'Intitule' => trim($_POST['Intitule'] ?? ''),
            'Capacite' => (int)($_POST['Capacite'] ?? 0),
        ]);
        $this->redirectTo('Salle', 'index');
    }

    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id salle manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Salle', 'index');
    }
}
