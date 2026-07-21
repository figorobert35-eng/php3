<?php
// ================================================================
//  Library/BaseManager.php
//  Classe de base pour tous les Managers.
//  Implémente IManager avec des requêtes SQL génériques.
//  Chaque Manager enfant déclare simplement $this->table.
// ================================================================

abstract class BaseManager implements IManager
{
    /** Connexion PDO partagée */
    private PDO $cn;

    /** Nom de la table SQL — défini par chaque Manager enfant */
    protected string $table;

    public function __construct()
    {
        $this->cn = PDOFactory::getCn();
    }

    /** Accès protégé à la connexion pour les classes enfants */
    protected function getCn(): PDO
    {
        return $this->cn;
    }

    // ----------------------------------------------------------------
    //  Lecture
    // ----------------------------------------------------------------

    /** Retourne tous les enregistrements de la table */
    public function findAll(): array
    {
        return $this->getCn()
                    ->query("SELECT * FROM {$this->table}")
                    ->fetchAll();
    }

    /** Retourne un enregistrement par son id */
    public function findOne(int $id): mixed
    {
        $stmt = $this->getCn()->prepare(
            "SELECT * FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Recherche avec critères dynamiques.
     * Exemple : find(["Filiere = 2", "Nom = 'Ali'"], " AND ")
     */
    public function find(array $criterias = [], string $operator = " AND "): array
    {
        $where = empty($criterias) ? '' : ' WHERE ' . implode($operator, $criterias);
        return $this->getCn()
                    ->query("SELECT * FROM {$this->table}" . $where)
                    ->fetchAll();
    }

    // ----------------------------------------------------------------
    //  Écriture
    // ----------------------------------------------------------------

    /**
     * Insère ou met à jour selon la présence de l'id.
     * Accepte un objet (avec toArray()) ou un tableau associatif.
     */
    public function save(mixed $entity): bool
    {
        // Convertir en tableau si c'est un objet
        $data = is_object($entity) ? $entity->toArray() : $entity;

        $id = $data['id'] ?? null;
        unset($data['id']); // on ne met jamais id dans SET/VALUES

        $cols   = array_keys($data);
        $values = array_values($data);

        if (empty($id)) {
            // INSERT
            $placeholders = implode(', ', array_fill(0, count($cols), '?'));
            $colList      = implode(', ', $cols);
            $sql = "INSERT INTO {$this->table} ($colList) VALUES ($placeholders)";
        } else {
            // UPDATE
            $setParts = implode(' = ?, ', $cols) . ' = ?';
            $values[] = $id; // id en dernier pour le WHERE
            $sql = "UPDATE {$this->table} SET $setParts WHERE id = ?";
        }

        return $this->getCn()->prepare($sql)->execute($values);
    }

    /**
     * INSERT forcé (avec id fixe — ex: réservation qui conserve l'id salle).
     * Accepte un objet ou un tableau.
     */
    public function insert(mixed $entity): bool
    {
        $data         = is_object($entity) ? $entity->toArray() : $entity;
        $cols         = array_keys($data);
        $values       = array_values($data);
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $colList      = implode(', ', $cols);
        $sql = "INSERT INTO {$this->table} ($colList) VALUES ($placeholders)";
        return $this->getCn()->prepare($sql)->execute($values);
    }

    /** Supprime un enregistrement par son id */
    public function delete(int $id): bool
    {
        return $this->getCn()
                    ->prepare("DELETE FROM {$this->table} WHERE id = ?")
                    ->execute([$id]);
    }
}
