<footer class="footer mt-auto py-3 bg-dark fixed-bottom ">
  <div class="container foot">
    <div class="row justify-content-between">
      <div class="col-auto">
        <span class="text-muted">Doctorado en Antropología UCN UTA</span>
      </div>
      <div class="col-auto">
      <span class="text-muted">Contacto<i class="fa-solid fa-envelope"></i></span>
      <p></p>
      
      </div>

    </div>
  </div>
</footer>
<script src="<?php echo RUTA;?>/dist/js/bootstrap.bundle.min.js?"></script>
<script src="<?php echo RUTA;?>js/jquery-3.7.0.min.js"></script>
<script src="<?php echo RUTA;?>js/components/crudHtml.js?v=<?php echo filemtime(__DIR__ . '/../js/components/crudHtml.js');?>"></script>
<script type="application/json" id="crud-csrf-config"><?php
echo json_encode([
    'token' => \App\Security\CrudCsrf::token(),
    'endpoints' => [
        RUTA . 'ajax/admin.php', RUTA . 'ajax/docente.php', RUTA . 'ajax/estudiante.php',
        RUTA . 'ajax/institucion.php', RUTA . 'ajax/titulo.php', RUTA . 'ajax/pueblo.php',
    ],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
?></script>
<script src="<?php echo RUTA;?>js/crudCsrf.js?v=<?php echo filemtime(__DIR__ . '/../js/crudCsrf.js');?>"></script>
<script type="application/json" id="catalog-reference-config"><?php
echo json_encode(\App\Model\CatalogReferences::registry(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
?></script>
<script src="<?php echo RUTA;?>js/catalogReferences.js?v=<?php echo filemtime(__DIR__ . '/../js/catalogReferences.js');?>"></script>
<script src="<?php echo RUTA;?>js/fechaCivil.js"></script>
<script src="<?php echo RUTA;?>js/components/confirmDelete.js?v=<?php echo filemtime(__DIR__ . '/../js/components/confirmDelete.js');?>"></script>
<script src="<?php echo RUTA;?>js/funcAjax.js?v=<?php echo filemtime(__DIR__ . '/../js/funcAjax.js');?>"></script>
<script src="<?php echo RUTA;?>js/funcForm.js?v=<?php echo filemtime(__DIR__ . '/../js/funcForm.js');?>"></script>
<script src="<?php echo RUTA;?>js/funcValid.js"></script>
<script src="<?php echo RUTA;?>js/agrFormReporte.js"></script>
<script src="<?php echo RUTA;?>js/inicio.js?d=@DateTime.Now.ToString("ddMMyyddmmsss")"></script>
<script src="<?php echo RUTA;?>js/tableToExcel.js"></script>
<script src="<?php echo RUTA;?>js/buttons.js"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/agrFormDatPers.js?d=@DateTime.Now.ToString("ddMMyyddmmsss")"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/usuario.js?d=@DateTime.Now.ToString("ddMMyyddmmsss")"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/grado.js?d=@DateTime.Now.ToString("ddMMyyddmmsss")"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/postdoctorado.js?v=<?php echo filemtime(__DIR__ . '/scripts/postdoctorado.js');?>"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/publicacion.js?v=<?php echo filemtime(__DIR__ . '/scripts/publicacion.js');?>"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/congreso.js?v=<?php echo filemtime(__DIR__ . '/scripts/congreso.js');?>"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/proyecto.js?d=@DateTime.Now.ToString("ddMMyyddmmsss")"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/pasantia.js?v=<?php echo filemtime(__DIR__ . '/scripts/pasantia.js');?>"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/beca.js?v=<?php echo filemtime(__DIR__ . '/scripts/beca.js');?>"></script>
<script src="<?php echo RUTA;?>form-doc/scripts/tesis.js?v=<?php echo filemtime(__DIR__ . '/scripts/tesis.js');?>"></script>
</html>
    

   
    




      
      


