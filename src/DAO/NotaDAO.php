<?php

namespace App\DAO;

use App\Database\DBConnection;
use App\Model\Nota;
use InvalidArgumentException;
use PDO;

/**
 * @implements IDbAccess<Nota>
 */
class NotaDAO implements IDbAccess
{
    // Cada fila es converteix en un objecte Nota
    private const MODE = PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE;

    public function __construct(private DBConnection $connexio)
    {
    }

    public function findAll(): array
    {
        return [];
    }

    public function insert(object $entitat): int
    {
        $nota = $this->comprovarNota($entitat);
        $pdo = $this->connexio->getPDO();

        // L'id el genera MySQL: no s'envia
        $stmt = $pdo->prepare(
            'INSERT INTO notes (lead_id, usuari_id, text)
             VALUES (:lead_id, :usuari_id, :text)'
        );

        $stmt->execute([
            'lead_id'      => $nota->getLeadId(),
            'usuari_id' => $nota->getUsuariId(),
            'text'         => $nota->getText(),
        ]);

        return (int) $pdo->lastInsertId();
    }


    public function findByLead(int $leadId): array
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT notes.lead_id, notes.usuari_id, notes.text, notes.data_creacio, notes.id, usuaris.usuari AS autor
             FROM notes
             JOIN usuaris ON usuaris.id = notes.usuari_id
             WHERE notes.lead_id = :lead_id
             ORDER BY notes.data_creacio DESC'
        );

        $stmt->setFetchMode(self::MODE, Nota::class);
        $stmt->execute(['lead_id' => $leadId]);

        return $stmt->fetchAll();
    }






    public function findById(int $id): ?Nota
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'SELECT lead_id, usuari_id, text, id, data_creacio
             FROM notes
             WHERE id = :id'
        );

        $stmt->setFetchMode(self::MODE, Nota::class);
        $stmt->execute(['id' => $id]);

        $nota = $stmt->fetch();

        return $nota === false ? null : $nota;
    }



    public function update(object $entitat): void
    {
        $nota = $this->comprovarNota($entitat);

        if ($nota->getId() === null) {
            throw new InvalidArgumentException(
                'No es pot actualitzar un nota sense id.'
            );
        }

        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'UPDATE notes
             SET text = :text
             WHERE id = :id'
        );

        $stmt->execute([
            'text'      => $nota->getText(),
            'id'        => $nota->getId()
        ]);
    }

    public function delete(int $id): void
    {
        $pdo = $this->connexio->getPDO();

        $stmt = $pdo->prepare(
            'DELETE FROM notes WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
    }

    private function comprovarNota(object $entitat): Nota
    {
        if (!$entitat instanceof Nota) {
            throw new InvalidArgumentException(
                'NotaDAO només accepta objectes Nota.'
            );
        }

        return $entitat;
    }

    public function comptarPerLead(): array
    {
        $pdo = $this->connexio->getPDO();
        $stmt = $pdo->query('
            SELECT lead_id, COUNT(*) AS num_notes
            FROM notes
            GROUP BY lead_id'
        );
        return $resultat = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }   
}