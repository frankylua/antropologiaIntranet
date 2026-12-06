<?php
require_once __DIR__ . '/../src/bootstrap/session.php';
use App\Security\Authorization;

    ob_start();
    if (strlen(session_id()) < 1){
        session_start();//Validamos si existe o no la sesión
    }
    require_once __DIR__ . '/../src/bootstrap/app.php';
    if(!Authorization::hasAny(['admin', 'comite'])){
        header('Location:../index.php');
    }else
    {
    require('../form-doc/header.php');
?>
<div class="container mt-5">
    <div class="row m mb-5">
        <div class="col text-center">
            <h3 class=" mb-5">INTRANET DOCTORADO EN ANTROPOLOGÍA</h3>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4" id="inicio-accesos">
            <div class="col">
                <button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_estudiante"><i class="fa-solid fa-user-graduate fs-1" aria-hidden="true"></i><span class="fs-5">ESTUDIANTES</span></button>
            </div>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_docente"><i class="fa-solid fa-user fs-1" aria-hidden="true"></i><span class="fs-5">DOCENTES</span></button></div>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_curso_inicio"><i class="fa-solid fa-building-columns fs-1" aria-hidden="true"></i><span class="fs-5">CURSOS</span></button></div>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_cal_acad"><i class="fa-solid fa-calendar fs-1" aria-hidden="true"></i><span class="fs-5">CALENDARIO ACADÉMICO</span></button></div>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_regl"><i class="fa-solid fa-book fs-1" aria-hidden="true"></i><span class="fs-5">REGLAMENTO</span></button></div>
            <?php if (\App\Config\ReleaseFeatures::REPORTES): ?>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_reporte"><i class="fa-solid fa-file-lines fs-1" aria-hidden="true"></i><span class="fs-5">REPORTE DEL PROGRAMA</span></button></div>
            <?php endif; ?>
            <div class="col"><button type="button" class="btn-inicio w-100 h-100 p-4 d-flex flex-column align-items-center gap-3" id="btn_perfil"><i class="fa-solid fa-circle-user fs-1" aria-hidden="true"></i><span class="fs-5">MI PERFIL</span></button></div>
        </div>
     </div>   
</div> 
</div> 

<?php
    require('../form-doc/footer.php');
?>
<?php
}
ob_end_flush();
?>
