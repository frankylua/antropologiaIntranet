<?php
declare(strict_types=1);
namespace App\Model;

class Titulo {
    public function __construct(){
    }
    public function insertar($nombre,$tipo_grado){
        CatalogReferences::assertName((string)$nombre);

        $sql="INSERT INTO titulo_grado (id_titulo,tit_grado,tipo_grado) VALUES (NULL,'$nombre','$tipo_grado')";
        return ejecutarConsulta($sql);
    }
    public function insertarObtenerId($nombre,$tipo_grado){
        CatalogReferences::assertName((string)$nombre);

        $sql="INSERT INTO titulo_grado (id_titulo,tit_grado,tipo_grado) VALUES (NULL,'$nombre','$tipo_grado')";
        return obtenerIdConsulta($sql);
    }
    public function editar($id,$nombre){
        CatalogReferences::assertName((string)$nombre);

        CatalogReferences::assertEditable('titulo_grado', (int)$id);

        $sql="UPDATE titulo_grado SET tit_grado='$nombre' where id_titulo='$id'";
        return ejecutarEscritura($sql);
    }
    public function mostrarPorGrado($tipo){
         //consultar pueblos
         $sql="SELECT * FROM titulo_grado WHERE tipo_grado = '$tipo' ORDER BY tit_grado";
         return CatalogReferences::visible('titulo_grado', ejecutarConsultaResultados($sql));
    }
    public function eliminar($id){
        return CatalogReferences::removeResult('titulo_grado', (int)$id);
    }
}
