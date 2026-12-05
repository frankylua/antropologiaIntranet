<?php
declare(strict_types=1);
namespace App\Model;

class Beca {
    public function __construct(){
    }

    /*
     * Alias de compatibilidad para consumidores anteriores del CRUD.
     */
    public function insertar($nombre,$tipo_beca,$inst,$fecha_in,$fecha_ter,$alumno){
        return $this->crearBeca(
            (int) $alumno,
            (int) $nombre,
            (int) $inst,
            (string) $fecha_in,
            (string) $fecha_ter
        );
    }

    public function insertarObtenerId($nombre,$tipo_beca){
        $resultado = $this->crearNombreCatalogo(
            (string) $nombre,
            (int) $tipo_beca
        );

        if (
            (int) $resultado['filasAfectadas'] !== 1
            || $resultado['idInsertado'] === null
        ) {
            return null;
        }

        return $resultado['idInsertado'];
    }

    public function insertarList($nombre,$tipo_int){
        return $this->crearNombreCatalogo(
            (string) $nombre,
            (int) $tipo_int
        );
    }

    public function editar($id,$nombre){
        $catalogo = $this->obtenerNombreBeca((int) $id);

        if ($catalogo === null) {
            return [
                'filasAfectadas' => 0,
                'idInsertado' => null,
            ];
        }

        return $this->actualizarCatalogo(
            (int) $id,
            (string) $nombre,
            (int) $catalogo['tipo_beca']
        );
    }

    public function mostrar($usuario){
        return $this->listarBecas((int) $usuario);
    }

    public function mostrarLista($tipo){
        return $this->listarCatalogo((int) $tipo);
    }

    public function mostrarNomBeca($tipo_beca){
        return $this->listarOpcionesCatalogo((int) $tipo_beca);
    }

    /** @return array{filasAfectadas:int,idInsertado:?string} */
    public function crearBeca(
        int $alumno,
        int $nombreBeca,
        int $institucion,
        string $fechaInicio,
        string $fechaTermino
    ): array {
        CatalogReferences::assignments('beca',['nom_beca'=>$nombreBeca,'inst_beca'=>$institucion]);

        return ejecutarEscritura(
            'INSERT INTO beca '
            . '(nom_beca, inst_beca, fech_in, fech_ter, alumno) '
            . 'VALUES (:nombre_beca, :institucion, :fecha_inicio, :fecha_termino, :alumno)',
            [
                'nombre_beca' => $nombreBeca,
                'institucion' => $institucion,
                'fecha_inicio' => $fechaInicio,
                'fecha_termino' => $fechaTermino,
                'alumno' => $alumno,
            ],
            true
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function listarBecas(int $alumno): array
    {
        $consulta = conexion()->prepare(
            'SELECT b.id_beca, b.alumno, b.nom_beca, b.inst_beca, '
            . 'b.fech_in, b.fech_ter, n.beca, n.tipo_beca, '
            . 'i.inst '
            . 'FROM beca b '
            . 'JOIN nombre_beca n ON n.id_nom_beca = b.nom_beca '
            . 'JOIN institucion i ON i.id_inst = b.inst_beca '
            . 'WHERE b.alumno = :alumno '
            . 'ORDER BY n.tipo_beca, n.beca, b.id_beca'
        );
        $consulta->execute(['alumno' => $alumno]);

        return $consulta->fetchAll(\PDO::FETCH_ASSOC);
    }

    /** @return array<string, mixed>|null */
    public function obtenerBeca(int $idBeca, ?int $alumno = null): ?array
    {
        $sql = 'SELECT b.id_beca, b.alumno, b.nom_beca, b.inst_beca, '
            . 'b.fech_in, b.fech_ter, n.beca, n.tipo_beca, '
            . 'i.inst '
            . 'FROM beca b '
            . 'JOIN nombre_beca n ON n.id_nom_beca = b.nom_beca '
            . 'JOIN institucion i ON i.id_inst = b.inst_beca '
            . 'WHERE b.id_beca = :id_beca';

        $parametros = ['id_beca' => $idBeca];

        if ($alumno !== null) {
            $sql .= ' AND b.alumno = :alumno';
            $parametros['alumno'] = $alumno;
        }

        $consulta = conexion()->prepare($sql);
        $consulta->execute($parametros);
        $resultado = $consulta->fetch(\PDO::FETCH_ASSOC);

        return $resultado === false ? null : $resultado;
    }

    /** @return array{filasAfectadas:int,idInsertado:?string} */
    public function actualizarBeca(
        int $idBeca,
        int $alumno,
        int $nombreBeca,
        int $institucion,
        string $fechaInicio,
        string $fechaTermino
    ): array {
        CatalogReferences::assignments('beca',['nom_beca'=>$nombreBeca,'inst_beca'=>$institucion],$idBeca);

        return ejecutarEscritura(
            'UPDATE beca '
            . 'SET nom_beca = :nombre_beca, inst_beca = :institucion, '
            . 'fech_in = :fecha_inicio, fech_ter = :fecha_termino '
            . 'WHERE id_beca = :id_beca AND alumno = :alumno',
            [
                'nombre_beca' => $nombreBeca,
                'institucion' => $institucion,
                'fecha_inicio' => $fechaInicio,
                'fecha_termino' => $fechaTermino,
                'id_beca' => $idBeca,
                'alumno' => $alumno,
            ]
        );
    }

    /** @return array{filasAfectadas:int,idInsertado:?string} */
    public function eliminarBeca(int $idBeca, int $alumno): array
    {
        return ejecutarEscritura(
            'DELETE FROM beca '
            . 'WHERE id_beca = :id_beca AND alumno = :alumno',
            [
                'id_beca' => $idBeca,
                'alumno' => $alumno,
            ]
        );
    }

    public function usuarioEstudianteValido(int $usuario): bool
    {
        $consulta = conexion()->prepare(
            'SELECT '
            . 'EXISTS(SELECT 1 FROM estudiante e '
            . 'WHERE e.usuario = u.id_usuario) AS es_estudiante, '
            . 'EXISTS(SELECT 1 FROM profesor p '
            . 'WHERE p.usuario = u.id_usuario) AS es_profesor '
            . 'FROM usuario u '
            . 'WHERE u.id_usuario = :usuario'
        );
        $consulta->execute(['usuario' => $usuario]);
        $resultado = $consulta->fetch(\PDO::FETCH_ASSOC);

        if ($resultado === false) {
            return false;
        }

        return (int) $resultado['es_estudiante'] === 1
            && (int) $resultado['es_profesor'] === 0;
    }

    public function institucionExiste(int $institucion): bool
    {
        $consulta = conexion()->prepare(
            'SELECT 1 FROM institucion '
            . 'WHERE id_inst = :institucion LIMIT 1'
        );
        $consulta->execute(['institucion' => $institucion]);

        return $consulta->fetchColumn() !== false;
    }

    /** @return array<string, mixed>|null */
    public function obtenerNombreBeca(int $idNombreBeca): ?array
    {
        $consulta = conexion()->prepare(
            'SELECT id_nom_beca, beca, tipo_beca '
            . ($this->catalogoLegacy() ? ', estado_catalogo ' : '')
            . 'FROM nombre_beca '
            . 'WHERE id_nom_beca = :id_nombre_beca'
        );
        $consulta->execute(['id_nombre_beca' => $idNombreBeca]);
        $resultado = $consulta->fetch(\PDO::FETCH_ASSOC);

        return $resultado === false ? null : $resultado;
    }

    /**
     * @param array<string, mixed> $catalogo
     */
    public function catalogoSeleccionable(array $catalogo, int $tipo): bool
    {
        return isset($catalogo['id_nom_beca'], $catalogo['beca'], $catalogo['tipo_beca'])
            && in_array($tipo, [1, 2], true)
            && (int) $catalogo['tipo_beca'] === $tipo
            && trim((string) $catalogo['beca']) !== ''
            && (!isset($catalogo['estado_catalogo']) || $catalogo['estado_catalogo'] === 'APROBADA')
            && !CatalogReferences::technical('nombre_beca', (int) $catalogo['id_nom_beca']);
    }

    /** @return array<int, array<string, mixed>> */
    public function listarOpcionesCatalogo(int $tipo): array
    {
        $consulta = conexion()->prepare(
            'SELECT id_nom_beca, beca, tipo_beca FROM nombre_beca '
            . "WHERE tipo_beca = :tipo AND tipo_beca IN (1, 2) AND TRIM(beca) <> '' "
            . ($this->catalogoLegacy() ? "AND estado_catalogo = 'APROBADA' " : '')
            . 'ORDER BY beca, id_nom_beca'
        );
        $consulta->execute(['tipo' => $tipo]);
        return CatalogReferences::visible('nombre_beca', $consulta->fetchAll(\PDO::FETCH_ASSOC));
    }

    /** @return array<int, array<string, mixed>> */
    public function buscarCoincidenciasCatalogo(
        string $nombre,
        int $tipo,
        ?int $excluirId = null
    ): array {
        $sql = 'SELECT id_nom_beca, beca, tipo_beca '
            . ($this->catalogoLegacy() ? ', estado_catalogo ' : '')
            . 'FROM nombre_beca '
            . 'WHERE tipo_beca = :tipo';
        $parametros = ['tipo' => $tipo];

        if ($excluirId !== null) {
            $sql .= ' AND id_nom_beca <> :excluir_id';
            $parametros['excluir_id'] = $excluirId;
        }

        $sql .= ' ORDER BY id_nom_beca';

        $consulta = conexion()->prepare($sql);
        $consulta->execute($parametros);
        $coincidencias = [];

        foreach ($consulta->fetchAll(\PDO::FETCH_ASSOC) as $catalogo) {
            if (
                $this->nombresEquivalentes(
                    (string) $catalogo['beca'],
                    $nombre
                )
            ) {
                $coincidencias[] = $catalogo;
            }
        }

        return $coincidencias;
    }

    /**
     * @return array{
     *     filasAfectadas:int,
     *     idInsertado:string,
     *     idNombreBeca:int,
     *     catalogoCreado:bool
     * }
     */
    public function guardarBecaConNombre(
        int $alumno,
        string $nombre,
        int $tipo,
        int $institucion,
        string $fechaInicio,
        string $fechaTermino,
        ?int $idBeca = null
    ): array {
        CatalogReferences::assertName((string)$nombre);

        $pdo = conexion();

        if ($pdo->inTransaction()) {
            throw new \LogicException(
                'No se admite una transacción anidada para crear la Beca.'
            );
        }

        $pdo->beginTransaction();

        try {
            $actual = null;
            if ($idBeca !== null) {
                $consulta = $pdo->prepare('SELECT * FROM beca WHERE id_beca = ? AND alumno = ? FOR UPDATE');
                $consulta->execute([$idBeca, $alumno]);
                $actual = $consulta->fetch(\PDO::FETCH_ASSOC);
                if ($actual === false) {
                    throw new \DomainException('La Beca no pertenece al Estudiante indicado.');
                }
            }
            $catalogo = $this->buscarCatalogoUtilizableBloqueado(
                $nombre,
                $tipo
            );
            $catalogoCreado = false;

            if ($catalogo === null) {
                $resultadoCatalogo = $this->crearNombreCatalogo($nombre, $tipo);

                $idNombreBeca = (int) (
                    $resultadoCatalogo['idInsertado'] ?? 0
                );

                if (
                    (int) $resultadoCatalogo['filasAfectadas'] !== 1
                    || $idNombreBeca <= 0
                ) {
                    throw new \RuntimeException(
                        'No fue posible confirmar el nombre de Beca.'
                    );
                }

                $catalogoCreado = true;
            } else {
                $idNombreBeca = (int) $catalogo['id_nom_beca'];
            }

            $sinCambios = $actual !== null && (int) $actual['nom_beca'] === $idNombreBeca
                && (int) $actual['inst_beca'] === $institucion
                && $actual['fech_in'] === $fechaInicio && $actual['fech_ter'] === $fechaTermino;
            $resultadoBeca = $sinCambios ? ['filasAfectadas' => 0, 'idInsertado' => null] : ($idBeca === null ? $this->crearBeca(
                $alumno,
                $idNombreBeca,
                $institucion,
                $fechaInicio,
                $fechaTermino
            ) : $this->actualizarBeca($idBeca, $alumno, $idNombreBeca, $institucion, $fechaInicio, $fechaTermino));

            if (
                (!$sinCambios && (int) $resultadoBeca['filasAfectadas'] !== 1)
                || ($idBeca === null && (int) ($resultadoBeca['idInsertado'] ?? 0) <= 0)
            ) {
                throw new \RuntimeException(
                    'No fue posible confirmar el registro de la Beca.'
                );
            }

            $pdo->commit();

            return [
                'filasAfectadas' => (int) $resultadoBeca['filasAfectadas'],
                'idInsertado' => $idBeca === null ? $resultadoBeca['idInsertado'] : (string) $idBeca,
                'idNombreBeca' => $idNombreBeca,
                'catalogoCreado' => $catalogoCreado,
            ];
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $error;
        }
    }

    /** @return array<int, array<string, mixed>> */
    public function listarCatalogo(?int $tipo): array
    {
        $sql = 'SELECT n.id_nom_beca, n.beca, n.tipo_beca, COUNT(b.id_beca) AS referencias '
            . 'FROM nombre_beca n LEFT JOIN beca b ON b.nom_beca = n.id_nom_beca '
            . "WHERE n.tipo_beca IN (1, 2) AND TRIM(n.beca) <> ''";
        $parametros = [];
        if ($tipo !== null) {
            $sql .= ' AND n.tipo_beca = :tipo';
            $parametros['tipo'] = $tipo;
        }
        $sql .= ' GROUP BY n.id_nom_beca, n.beca, n.tipo_beca ORDER BY n.tipo_beca, n.beca, n.id_nom_beca';
        $consulta = conexion()->prepare($sql);
        $consulta->execute($parametros);
        return CatalogReferences::visible('nombre_beca', $consulta->fetchAll(\PDO::FETCH_ASSOC));
    }

    /** @return array{filasAfectadas:int,idInsertado:?string} */
    public function crearNombreCatalogo(
        string $nombre,
        int $tipo
    ): array {
        CatalogReferences::assertName((string)$nombre);

        if (!in_array($tipo, [1, 2], true) || trim($nombre) === '') {
            throw new \InvalidArgumentException('Nombre o tipo de Beca no válido.');
        }
        // Compatibilidad durante el despliegue; después de la migración solo se escriben nombre y tipo.
        $legacy = $this->catalogoLegacy();
        return ejecutarEscritura(
            'INSERT INTO nombre_beca (beca, tipo_beca' . ($legacy ? ', estado_catalogo' : '') . ') '
            . 'VALUES (:nombre, :tipo' . ($legacy ? ", 'APROBADA'" : '') . ')',
            ['nombre' => $nombre, 'tipo' => $tipo],
            true
        );
    }

    /** @return array{filasAfectadas:int,idInsertado:?string} */
    public function actualizarCatalogo(
        int $idNombreBeca,
        string $nombre,
        int $tipo
    ): array {
        CatalogReferences::assertName((string)$nombre);

        CatalogReferences::assertEditable('nombre_beca',$idNombreBeca);

        return ejecutarEscritura(
            'UPDATE nombre_beca '
            . 'SET beca = :nombre, tipo_beca = :tipo '
            . 'WHERE id_nom_beca = :id_nombre_beca',
            [
                'nombre' => $nombre,
                'tipo' => $tipo,
                'id_nombre_beca' => $idNombreBeca,
            ]
        );
    }

    public function eliminarCatalogo(int $idNombreBeca): array
    {
        return CatalogReferences::removeResult('nombre_beca',$idNombreBeca);
    }

    public function contarReferenciasCatalogo(int $idNombreBeca): int
    {
        $consulta = conexion()->prepare(
            'SELECT COUNT(*) FROM beca '
            . 'WHERE nom_beca = :id_nombre_beca'
        );
        $consulta->execute(['id_nombre_beca' => $idNombreBeca]);

        return (int) $consulta->fetchColumn();
    }

    /** @return array<string, mixed>|null */
    private function buscarCatalogoUtilizableBloqueado(string $nombre, int $tipo): ?array
    {
        $consulta = conexion()->prepare(
            'SELECT id_nom_beca, beca, tipo_beca FROM nombre_beca '
            . "WHERE tipo_beca = :tipo AND TRIM(beca) <> '' "
            . ($this->catalogoLegacy() ? "AND estado_catalogo = 'APROBADA' " : '')
            . 'ORDER BY id_nom_beca FOR UPDATE'
        );
        $consulta->execute(['tipo' => $tipo]);
        foreach ($consulta->fetchAll(\PDO::FETCH_ASSOC) as $catalogo) {
            if (!CatalogReferences::technical('nombre_beca', (int) $catalogo['id_nom_beca'])
                && $this->nombresEquivalentes((string) $catalogo['beca'], $nombre)) {
                return $catalogo;
            }
        }
        return null;
    }

    /** Permite publicar el código antes de ejecutar el DDL autorizado por separado. */
    private function catalogoLegacy(): bool
    {
        return (int) conexion()->query(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() "
            . "AND TABLE_NAME = 'nombre_beca' AND COLUMN_NAME = 'estado_catalogo'"
        )->fetchColumn() === 1;
    }

    private function nombresEquivalentes(
        string $nombreExistente,
        string $nombreBuscado
    ): bool {
        $consulta = conexion()->prepare(
            'SELECT :nombre_existente = :nombre_buscado'
        );
        $consulta->execute([
            'nombre_existente' => $this->normalizarEspacios(
                $nombreExistente
            ),
            'nombre_buscado' => $this->normalizarEspacios(
                $nombreBuscado
            ),
        ]);

        return (int) $consulta->fetchColumn() === 1;
    }

    private function normalizarEspacios(string $nombre): string
    {
        $normalizado = preg_replace('/\s+/u', ' ', trim($nombre));

        return $normalizado === null ? trim($nombre) : $normalizado;
    }
}
?>
