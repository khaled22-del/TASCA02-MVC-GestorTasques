<?php
/**
 * Connexio a la base de dades MySQL amb PDO.
 * Patro Singleton: nomes hi ha una instancia de connexio durant tota la
 * petició, i sempre es la mateixa (constructor privat + getInstance()).
 */
class Database
{
    private static ?Database $instance = null;

    // Dades de connexio. Canvia-les aqui si el teu MySQL local es diferent.
    private const HOST = 'localhost';
    private const DBNAME = 'mini_mvc';
    private const USER = 'root';
    private const PASS = '';
    private const CHARSET = 'utf8mb4';

    private \PDO $connexio;

    // Privat: ningu pot fer "new Database()" des de fora.
    private function __construct()
    {
        $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::DBNAME . ';charset=' . self::CHARSET;

        try {
            $this->connexio = new \PDO($dsn, self::USER, self::PASS, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
            // Sense connexio no te sentit continuar: aturem l'aplicacio amb un missatge clar.
            die('Error de connexio a la base de dades: ' . $e->getMessage());
        }
    }

    // Unic punt d'entrada per obtenir la instancia (la crea nomes la primera vegada).
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function getConnexio(): \PDO
    {
        return $this->connexio;
    }

    // Evita que algu pugui duplicar la instancia fent clone.
    private function __clone(): void
    {
    }
}
