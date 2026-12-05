<?php
declare(strict_types=1);
namespace App\Model;

class Institucion {
    public function __construct(){
    }
    public function insertar($nombre){
        CatalogReferences::assertName((string)$nombre);

        return ejecutarEscritura(
            'INSERT INTO institucion (inst) VALUES (:nombre)',
            ['nombre' => $nombre]
        );
    }
    public function insertarObtenerId($nombre){
        CatalogReferences::assertName((string)$nombre);

        $resultado = ejecutarEscritura(
            'INSERT INTO institucion (inst) VALUES (:nombre)',
            ['nombre' => $nombre],
            true
        );
        return $resultado['idInsertado'];
    }
    public function resolverId(
        int $idInstitucion,
        ?string $institucionNueva
    ): int {
        $pdo = conexion();
        if ($pdo->inTransaction() !== true) {
            throw new \RuntimeException('Se requiere una transacción activa para resolver la institución.');
        }

        $esExistente = $idInstitucion > 0 && $institucionNueva === null;
        $esNueva = $idInstitucion === 0 && $institucionNueva !== null;
        if (!$esExistente && !$esNueva) {
            throw new \InvalidArgumentException('Debe indicar una institución existente o una institución nueva.');
        }

        if ($esExistente) {
            $consulta = $pdo->prepare(
                'SELECT id_inst FROM institucion WHERE id_inst = :id_institucion LIMIT 1'
            );
            $consulta->execute(['id_institucion' => $idInstitucion]);
            if ($consulta->fetchColumn() === false) {
                throw new \DomainException('La institución indicada no existe.');
            }

            return $idInstitucion;
        }

        $nombre = trim($institucionNueva);
        CatalogReferences::assertName($nombre);
        if ($nombre === '') {
            throw new \InvalidArgumentException('El nombre de la institución nueva no puede estar vacío.');
        }

        $resultado = ejecutarEscritura(
            'INSERT INTO institucion (inst) VALUES (:institucion)',
            ['institucion' => $nombre],
            true
        );
        $idInsertado = isset($resultado['idInsertado']) ? (int) $resultado['idInsertado'] : 0;
        if ((int) $resultado['filasAfectadas'] !== 1 || $idInsertado <= 0) {
            throw new \RuntimeException('No fue posible confirmar la creación de la institución.');
        }

        return $idInsertado;
    }
    public function editar($id,$nombre){
        CatalogReferences::assertName((string)$nombre);

        CatalogReferences::assertEditable('institucion', (int)$id);

        return ejecutarEscritura(
            'UPDATE institucion SET inst = :nombre WHERE id_inst = :id',
            ['nombre' => $nombre, 'id' => (int) $id]
        );
    }
    public function mostrarConsultaOrdenada(){
         //consultar pueblos
         $sql1="SELECT * FROM institucion WHERE inst = 'universidad catolica del norte' OR inst='universidad de tarapaca'";
         $sql2="SELECT * FROM institucion WHERE inst LIKE 'universidad%' AND inst!='universidad de tarapaca' AND inst != 'universidad catolica del norte' ORDER BY inst";
         $sql3="SELECT * FROM institucion WHERE inst NOT LIKE 'universidad%' AND inst!='universidad de tarapaca' AND inst != 'universidad catolica del norte' ORDER BY inst";
         $respuesta1=ejecutarConsultaResultados($sql1);
         $respuesta2=ejecutarConsultaResultados($sql2);
         $respuesta3=ejecutarConsultaResultados($sql3);
         $institutos = array_merge_recursive($respuesta1,$respuesta2,$respuesta3);
         return CatalogReferences::visible('institucion', $institutos);

    }
    public function eliminar($id){
        return CatalogReferences::removeResult('institucion', (int)$id);
    }
}
?>
