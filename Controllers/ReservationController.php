<?php
// ================================================================
//  Controllers/ReservationController.php
//  CRUD pour les réservations de salles.
// ================================================================

class ReservationController extends BaseController
{
    private ReservationManager $manager;
    private SalleManager       $salleManager;
    private ProfManager        $profManager;

    public function __construct()
    {
        parent::__construct();
        $this->manager      = new ReservationManager();
        $this->salleManager = new SalleManager();
        $this->profManager  = new ProfManager();
    }

    public function index(?int $id = null): void
    {
        $this->render('Views/Reservation/vListe.php', [
            'reservations' => $this->manager->findAll(),
        ]);
    }

    public function detail(?int $id = null): void
    {
        if (!$id) throw new Exception("Id réservation manquant.");
        $r = $this->manager->findOne($id);
        if (!$r) throw new Exception("Réservation #$id introuvable.");
        $this->render('Views/Reservation/vDetail.php', ['reservation' => $r]);
    }

    public function ajouter(?int $id = null): void
    {
        $this->render('Views/Reservation/vForm.php', [
            'reservation' => null,
            'salles'      => $this->salleManager->findAll(),
            'profs'       => $this->profManager->findAll(),
            'modeEdit'    => false,
        ]);
    }

    public function creer(?int $id = null): void
    {
        $this->manager->save([
            'Salle'  => (int)($_POST['Salle']  ?? 0),
            'Prof'   => (int)($_POST['Prof']   ?? 0),
            'Date'   => $_POST['Date']  ?? '',
            'Heure'  => $_POST['Heure'] ?? '',
            'Duree'  => (int)($_POST['Duree']  ?? 1),
        ]);
        $this->redirectTo('Reservation', 'index');
    }

    public function modifier(?int $id = null): void
    {
        if (!$id) throw new Exception("Id réservation manquant.");
        $r = $this->manager->findOne($id);
        if (!$r) throw new Exception("Réservation #$id introuvable.");
        $this->render('Views/Reservation/vForm.php', [
            'reservation' => $r,
            'salles'      => $this->salleManager->findAll(),
            'profs'       => $this->profManager->findAll(),
            'modeEdit'    => true,
        ]);
    }

    public function update(?int $id = null): void
    {
        if (!$id) throw new Exception("Id réservation manquant.");
        $this->manager->save([
            'id'    => $id,
            'Salle' => (int)($_POST['Salle']  ?? 0),
            'Prof'  => (int)($_POST['Prof']   ?? 0),
            'Date'  => $_POST['Date']  ?? '',
            'Heure' => $_POST['Heure'] ?? '',
            'Duree' => (int)($_POST['Duree']  ?? 1),
        ]);
        $this->redirectTo('Reservation', 'index');
    }

    public function supprimer(?int $id = null): void
    {
        if (!$id) throw new Exception("Id réservation manquant.");
        $this->manager->delete($id);
        $this->redirectTo('Reservation', 'index');
    }
}
