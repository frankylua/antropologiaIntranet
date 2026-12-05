<?php
declare(strict_types=1);
namespace App\Model;

class Pueblo {
    public function __construct(){
    }
    public function insertar($nombre){
        CatalogReferences::assertName((string)$nombre);

        $sql="INSERT INTO pueblo (id_pueblo,pueblo) VALUES (NULL,'$nombre')";
        return ejecutarEscritura($sql);
    }
    public function editar($id,$nombre){
        CatalogReferences::assertName((string)$nombre);

        CatalogReferences::assertEditable('pueblo', (int)$id);

        $sql="UPDATE pueblo SET pueblo='$nombre' where id_pueblo='$id'";
        return ejecutarEscritura($sql);
    }
    public function mostrar(){
         //consultar pueblos
         $sql="SELECT * FROM pueblo ORDER BY pueblo";
         $rows=CatalogReferences::visible('pueblo', ejecutarConsultaResultados($sql));
         foreach($rows as &$row)$row['protegido']=(int)$row['id_pueblo']===1;
         return $rows;
    }
    public function eliminar($id){
        return CatalogReferences::removeResult('pueblo', (int)$id);
    }
}
