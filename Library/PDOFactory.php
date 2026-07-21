<?php
// ================================================================
//  Library/PDOFactory.php
//  Fabrique de connexion PDO — singleton statique.
//  Un seul objet PDO est créé pour toute la durée de la requête.
// ================================================================

class PDOFactory
{
    /** Instance unique de PDO (singleton) */
    private static ?PDO $cn = null;

    /**
     * Retourne la connexion PDO, en la créant si nécessaire.
     * Les paramètres de connexion sont lus depuis Config/config.php
     * via les constantes DB_HOST, DB_NAME, DB_USER, DB_PASS.
     */
    public static function getCn(): PDO
    {
        if (self::$cn === null) {
            self::$cn = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS
            );
            // Les erreurs SQL lèvent des PDOException automatiquement
            self::$cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Les résultats sont retournés sous forme de tableaux associatifs
            self::$cn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$cn;
    }
}
