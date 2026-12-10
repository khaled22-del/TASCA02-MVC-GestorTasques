<?php
/**
 * Model Tasca: tota la logica de dades i de negoci relacionada amb la
 * taula "tasques". Cap controlador ni vista parla directament amb PDO:
 * sempre passen per aqui.
 */
class Tasca
{
    private \PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnexio();
    }

    // Totes les tasques, les mes recents primer.
    public function getAll(): array
    {
        $sentencia = $this->db->query('SELECT id, nom FROM tasques ORDER BY id DESC');

        return $sentencia->fetchAll();
    }

    // Busca una tasca pel seu id. Retorna null si no existeix.
    public function find(int $id): ?array
    {
        $sentencia = $this->db->prepare('SELECT id, nom FROM tasques WHERE id = :id');
        $sentencia->execute(['id' => $id]);
        $tasca = $sentencia->fetch();

        return $tasca === false ? null : $tasca;
    }

    // Crea una tasca nova i retorna l'id generat.
    public function create(string $nom): int
    {
        $sentencia = $this->db->prepare('INSERT INTO tasques (nom) VALUES (:nom)');
        $sentencia->execute(['nom' => $nom]);

        return (int) $this->db->lastInsertId();
    }

    // Actualitza el nom d'una tasca existent.
    public function update(int $id, string $nom): bool
    {
        $sentencia = $this->db->prepare('UPDATE tasques SET nom = :nom WHERE id = :id');

        return $sentencia->execute(['nom' => $nom, 'id' => $id]);
    }

    // Elimina una tasca.
    public function delete(int $id): bool
    {
        $sentencia = $this->db->prepare('DELETE FROM tasques WHERE id = :id');

        return $sentencia->execute(['id' => $id]);
    }

    // Nombre total de tasques registrades.
    public function total(): int
    {
        $sentencia = $this->db->query('SELECT COUNT(*) AS total FROM tasques');

        return (int) $sentencia->fetch()['total'];
    }
}
