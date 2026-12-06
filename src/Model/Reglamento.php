<?php
declare(strict_types=1);

namespace App\Model;

use PDO;
use RuntimeException;
use Throwable;

final class Reglamento
{
    /** @return list<array<string,mixed>> */
    public function listar(): array
    {
        return conexion()->query('SELECT id_regl AS id_reglamento, titulo, fecha_creacion FROM reglamento '
            . 'ORDER BY id_regl DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregar(string $titulo, string $bytes): int
    {
        $pdo = conexion();
        $pdo->beginTransaction();
        try {
            $documento = (new Documento())->insertar(null, 'application/pdf', strlen($bytes),
                $bytes, hash('sha256', $bytes));
            $q = $pdo->prepare('INSERT INTO reglamento (titulo, id_documento) VALUES (:titulo, :documento)');
            $q->execute(['titulo'=>$titulo, 'documento'=>(int)$documento['idInsertado']]);
            $id = (int)$pdo->lastInsertId();
            if ($q->rowCount() !== 1 || $id < 1) throw new RuntimeException('Alta de reglamento incompleta.');
            $pdo->commit();
            return $id;
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
    }

    /** @return array<string,mixed>|null */
    public function obtener(int $id): ?array
    {
        $q = conexion()->prepare('SELECT r.id_regl AS id_reglamento, r.titulo, d.mime_type, d.tamanio, '
            . 'd.archivo, d.checksum_sha256 FROM reglamento r '
            . 'INNER JOIN documento d ON d.id_documento=r.id_documento WHERE r.id_regl=:id');
        $q->execute(['id'=>$id]);
        $row = $q->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
}
