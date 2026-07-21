<?php
// ================================================================
//  Models/Etudiant.php  –  Entité étudiant
// ================================================================

class Etudiant
{
    private ?int   $id;
    private string $nom;
    private string $prenom;
    private ?int   $filiere; // id de la filière

    public function __construct(?int $id, string $nom, string $prenom, ?int $filiere = null)
    {
        $this->id      = $id;
        $this->nom     = $nom;
        $this->prenom  = $prenom;
        $this->filiere = $filiere;
    }

    // --- Getters ---
    public function getId(): ?int    { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getPrenom(): string { return $this->prenom; }
    public function getFiliere(): ?int  { return $this->filiere; }

    // --- Setters ---
    public function setNom(string $nom): void       { $this->nom = $nom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }
    public function setFiliere(?int $f): void       { $this->filiere = $f; }

    /** Convertit l'objet en tableau pour BaseManager::save() */
    public function toArray(): array
    {
        return [
            'id'      => $this->id,
            'Nom'     => $this->nom,
            'Prenom'  => $this->prenom,
            'Filiere' => $this->filiere,
        ];
    }

    public function __toString(): string
    {
        return "{$this->prenom} {$this->nom}";
    }
}
