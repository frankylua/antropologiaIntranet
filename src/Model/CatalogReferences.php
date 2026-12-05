<?php
declare(strict_types=1);
namespace App\Model;

use PDO;
use DomainException;

/** Catálogos editables: retirar opciones sin eliminar sus registros de negocio. */
final class CatalogReferences
{
    public const CATALOGS = [
        'institucion' => ['id'=>'id_inst','label'=>'inst','type'=>null],
        'pueblo' => ['id'=>'id_pueblo','label'=>'pueblo','type'=>null],
        'titulo_grado' => ['id'=>'id_titulo','label'=>'tit_grado','type'=>'tipo_grado'],
        'financiamiento' => ['id'=>'id_financ','label'=>'financiamiento','type'=>null],
        'nombre_beca' => ['id'=>'id_nom_beca','label'=>'beca','type'=>'tipo_beca'],
    ];
    public const REFERENCES = [
        'institucion' => [
            ['beca','inst_beca','id_beca'], ['cotutela','inst_cot','id_cotutela'],
            ['grado_academico','inst_grado','id_grado'], ['pasantia','inst_pasant','id_pasantia'],
            ['postdoctorado','inst_postdoc','id_postdoc'], ['proyecto_investigacion','inst_proy','id_proyecto'],
            ['tesis','inst_tesis','id_tesis'], ['usuario','inst_usuario','id_usuario'],
        ],
        'pueblo' => [['usuario','pueblo','id_usuario']],
        'titulo_grado' => [['grado_academico','tit_grado','id_grado']],
        'financiamiento' => [['proyecto_investigacion','fuente_financiamiento','id_proyecto']],
        'nombre_beca' => [['beca','nom_beca','id_beca']],
    ];

    /** Antes de la migración no existen filas técnicas: READ sigue siendo compatible. */
    public static function registry(?PDO $pdo=null): array
    {
        $pdo ??= \conexion();
        try {
            return $pdo->query('SELECT catalogo,tipo,id_registro FROM catalogo_sistema')->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $error) {
            if (in_array((string)$error->getCode(),['42S02'],true)
                || ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME)==='sqlite' && str_contains($error->getMessage(),'no such table'))) return [];
            throw $error;
        }
    }

    public static function technical(string $catalog, int $id, ?PDO $pdo=null): bool
    {
        foreach (self::registry($pdo) as $row) {
            if ($row['catalogo']===$catalog && (int)$row['id_registro']===$id) return true;
        }
        return false;
    }

    public static function visible(string $catalog, array $rows): array
    {
        $key=self::CATALOGS[$catalog]['id'];
        $ids=[];foreach(self::registry() as $r)if($r['catalogo']===$catalog)$ids[(int)$r['id_registro']]=true;
        return array_values(array_filter($rows,static fn(array $r):bool=>!isset($ids[(int)$r[$key]])));
    }

    public static function assertEditable(string $catalog,int $id): void
    {
        if(($catalog==='pueblo'&&$id===1)||self::technical($catalog,$id))throw new DomainException('REGISTRO_SISTEMA_PROTEGIDO',409);
    }

    public static function assertName(string $name): void
    {
        if(mb_strtolower(trim($name),'UTF-8')==='sin asignar')throw new DomainException('NOMBRE_RESERVADO_SISTEMA',422);
    }

    /** Se conserva un valor retirado únicamente en la misma fila/campo ya afectada. */
    public static function assignments(string $table,array $values,?int $id=null): void
    {
        $pdo=\conexion();$registry=self::registry($pdo);if($registry===[])return;
        foreach(self::REFERENCES as $catalog=>$references)foreach($references as [$child,$column,$key]){
            if($child!==$table || !array_key_exists($column,$values))continue;
            $value=(int)$values[$column];$technical=false;
            foreach($registry as$r)if($r['catalogo']===$catalog&&(int)$r['id_registro']===$value)$technical=true;
            if(!$technical)continue;
            if($id===null)throw new DomainException('SIN_ASIGNAR_NO_SELECCIONABLE',422);
            $q=$pdo->prepare("SELECT {$column} FROM {$child} WHERE {$key}=:id".($pdo->inTransaction()?' FOR UPDATE':''));
            $q->execute(['id'=>$id]);$old=$q->fetchColumn();
            if($old===false||(int)$old!==$value)throw new DomainException('SIN_ASIGNAR_NO_SELECCIONABLE',422);
        }
    }

    private static function ready(PDO $pdo): void
    {
        $registry=self::registry($pdo);
        $required=['institucion'=>[0],'pueblo'=>[0],'titulo_grado'=>[1,2,3,4],'financiamiento'=>[0],'nombre_beca'=>[1,2]];
        foreach($required as$catalog=>$types)foreach($types as$type){
            $matches=array_values(array_filter($registry,static fn($r)=>$r['catalogo']===$catalog&&(int)$r['tipo']===$type));
            if(count($matches)!==1)throw new DomainException('CATALOGOS_MIGRACION_PENDIENTE',409);
            $config=self::CATALOGS[$catalog];$key=$config['id'];$q=$pdo->prepare("SELECT * FROM {$catalog} WHERE {$key}=?");
            $q->execute([(int)$matches[0]['id_registro']]);$technical=$q->fetch(PDO::FETCH_ASSOC);
            if(!$technical||$technical[$config['label']]!=='Sin asignar'
                ||($config['type']!==null&&(int)$technical[$config['type']]!==$type))throw new DomainException('CATALOGOS_MIGRACION_PENDIENTE',409);
        }
        $q=$pdo->query("SELECT version FROM catalogo_politica WHERE id=1");
        if((int)$q->fetchColumn()!==1)throw new DomainException('CATALOGOS_MIGRACION_PENDIENTE',409);
        $q=$pdo->query('SELECT id FROM catalogo_eliminacion WHERE 1=0');
        // La BD es la última barrera: todas las referencias deben estar declaradas y ser RESTRICT.
        if($pdo->getAttribute(PDO::ATTR_DRIVER_NAME)==='mysql'){
            $tables=['catalogo_sistema','catalogo_politica','catalogo_eliminacion'];
            foreach(self::REFERENCES as$c=>$refs){$tables[]=$c;foreach($refs as[$t])$tables[]=$t;}
            $tables=array_values(array_unique($tables));
            $q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND ENGINE=\'InnoDB\' AND TABLE_NAME IN ('.implode(',',array_fill(0,count($tables),'?')).')');
            $q->execute($tables);if((int)$q->fetchColumn()!==count($tables))throw new DomainException('CATALOGOS_FK_NO_SEGURAS',409);
            $q=$pdo->query("SELECT k.TABLE_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.TABLE_NAME=k.TABLE_NAME AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_NAME IN ('institucion','pueblo','titulo_grado','financiamiento','nombre_beca')");
            $actual=$q->fetchAll(PDO::FETCH_ASSOC);$expected=[];
            foreach(self::REFERENCES as$c=>$refs)foreach($refs as[$t,$col])$expected[$c.'|'.$t.'|'.$col]=true;
            foreach($actual as$r){$k=$r['REFERENCED_TABLE_NAME'].'|'.$r['TABLE_NAME'].'|'.$r['COLUMN_NAME'];if(!isset($expected[$k])||$r['DELETE_RULE']!=='RESTRICT'||$r['REFERENCED_COLUMN_NAME']!==self::CATALOGS[$r['REFERENCED_TABLE_NAME']]['id'])throw new DomainException('CATALOGOS_FK_NO_SEGURAS',409);unset($expected[$k]);}
            if($expected!==[])throw new DomainException('CATALOGOS_FK_NO_SEGURAS',409);
        }
    }

    public static function remove(string $catalog,int $id): array
    {
        if(!isset(self::CATALOGS[$catalog])||$id<1)throw new DomainException('CATALOGO_INVALIDO',422);
        $pdo=\conexion();self::ready($pdo);
        $actor=$_SESSION['login']??null;
        if((!is_int($actor)&&!is_string($actor))||filter_var($actor,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]])===false)throw new DomainException('NO_AUTORIZADO',403);
        $authorized=false;foreach(['admin','comite']as$role){$value=$_SESSION[$role]??null;if((is_int($value)||is_string($value))&&(string)$value===(string)$actor)$authorized=true;}
        if(!$authorized)throw new DomainException('NO_AUTORIZADO',403);
        if($pdo->inTransaction())throw new DomainException('TRANSACCION_INCOMPATIBLE',409);
        $config=self::CATALOGS[$catalog];$key=$config['id'];
        if(!$pdo->beginTransaction())throw new \RuntimeException('CATALOGO_TRANSACCION_NO_INICIADA');
        try{
            $q=$pdo->prepare("SELECT * FROM {$catalog} WHERE {$key}=? FOR UPDATE");$q->execute([$id]);$original=$q->fetch(PDO::FETCH_ASSOC);
            if($original===false){$pdo->rollBack();return ['ok'=>false,'codigo'=>'NO_ENCONTRADO','mensaje'=>'El registro ya no existe.','filasAfectadas'=>0,'idInsertado'=>null];}
            self::assertEditable($catalog,$id);
            $type=$config['type']===null?0:(int)$original[$config['type']];
            $changes=[];$total=0;$target=null;
            foreach(self::REFERENCES[$catalog] as[$table,$column,$pk]){
                $q=$pdo->prepare("SELECT {$pk} FROM {$table} WHERE {$column}=? FOR UPDATE");$q->execute([$id]);$ids=$q->fetchAll(PDO::FETCH_COLUMN);
                if($ids===[])continue;
                if($target===null){
                    $q=$pdo->prepare('SELECT id_registro FROM catalogo_sistema WHERE catalogo=? AND tipo=? FOR UPDATE');$q->execute([$catalog,$type]);$target=$q->fetchColumn();
                    if($target===false)throw new DomainException('CATALOGOS_MIGRACION_PENDIENTE',409);
                    $target=(int)$target;
                    $q=$pdo->prepare("SELECT {$key} FROM {$catalog} WHERE {$key}=? FOR UPDATE");$q->execute([$target]);if(!$q->fetchColumn())throw new DomainException('CATALOGOS_MIGRACION_PENDIENTE',409);
                }
                $q=$pdo->prepare("UPDATE {$table} SET {$column}=:destino WHERE {$column}=:origen");$q->execute(['destino'=>$target,'origen'=>$id]);
                if($q->rowCount()!==count($ids))throw new \RuntimeException('CATALOGO_REASIGNACION_INCOMPLETA');
                $changes[]=['tabla'=>$table,'columna'=>$column,'clave'=>$pk,'ids'=>array_map('intval',$ids)];$total+=count($ids);
            }
            $q=$pdo->prepare('INSERT INTO catalogo_eliminacion(catalogo,origen_id,destino_id,actor_login,original_json,referencias_json) VALUES (?,?,?,?,?,?)');
            $q->execute([$catalog,$id,$target,(int)$actor,json_encode($original,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),json_encode($changes,JSON_THROW_ON_ERROR)]);
            $q=$pdo->prepare("DELETE FROM {$catalog} WHERE {$key}=?");$q->execute([$id]);if($q->rowCount()!==1)throw new \RuntimeException('CATALOGO_ELIMINACION_INCOMPLETA');
            if(!$pdo->commit())throw new \RuntimeException('CATALOGO_COMMIT_NO_CONFIRMADO');
            return ['ok'=>true,'codigo'=>'ELIMINADO','mensaje'=>'Registro eliminado. '.($total>0?$total.' referencia(s) conservada(s) como Sin asignar.':'No tenía referencias.'),'filasAfectadas'=>1,'idInsertado'=>null,'referencias_reasignadas'=>$total];
        }catch(\Throwable$error){if($pdo->inTransaction())$pdo->rollBack();throw$error;}
    }

    public static function removeResult(string $catalog,int $id): array
    {
        try{return self::remove($catalog,$id);}
        catch(DomainException$error){
            $messages=[
                'REGISTRO_SISTEMA_PROTEGIDO'=>'Este registro del sistema está protegido.',
                'CATALOGOS_MIGRACION_PENDIENTE'=>'Debe ejecutar la migración de catálogos antes de eliminar opciones.',
                'CATALOGOS_FK_NO_SEGURAS'=>'La protección de referencias no está habilitada. No se eliminó ningún dato.',
                'NO_AUTORIZADO'=>'Debe iniciar sesión con un perfil autorizado.',
            ];
            return ['ok'=>false,'codigo'=>$error->getMessage(),'mensaje'=>$messages[$error->getMessage()]??'No fue posible eliminar la opción.','filasAfectadas'=>0,'idInsertado'=>null];
        }catch(\Throwable$error){
            error_log('CATALOGO_ELIMINACION_FAILED:'.get_class($error));
            return ['ok'=>false,'codigo'=>'ERROR_ELIMINACION','mensaje'=>'No fue posible eliminar la opción; no se guardaron cambios.','filasAfectadas'=>0,'idInsertado'=>null];
        }
    }
}
