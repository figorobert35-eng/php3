<?php
// ================================================================
//  Library/Interfaces.php
//  Contrats (interfaces) du projet — définissent ce que chaque
//  couche DOIT implémenter, sans imposer le "comment".
// ================================================================

// ----------------------------------------------------------------
//  Interface que tout Manager doit respecter
// ----------------------------------------------------------------
interface IManager
{
    /** Retourne tous les enregistrements de la table */
    public function findAll(): array;

    /** Retourne un seul enregistrement par son id */
    public function findOne(int $id): mixed;

    /** Supprime un enregistrement par son id */
    public function delete(int $id): bool;

    /** Insère ou met à jour un enregistrement (objet ou tableau) */
    public function save(mixed $entity): bool;
}

// ----------------------------------------------------------------
//  Interface que tout Controller doit respecter
// ----------------------------------------------------------------
interface IController
{
    /** Action par défaut (liste / accueil du module) */
    public function index(): void;
}
