<?php
require_once __DIR__ . '/../src/bootstrap/session.php';
ob_start();
if (strlen(session_id()) < 1) {
    session_start();//Validamos si existe o no la sesión
}
if (!isset($_SESSION['admin'])) {
    header('Location:../index.php');
} else {
    require '../form-doc/header.php';

    ?>
    <span class="loadPage">
        <img src="../img/loadPage.gif" alt="" width="10%" height="10%">
    </span>
    <div class="container mt-5" id="tabla_admin">
        <div class="row">

            <div class="row mt-5">
                <div class="col-12">
                    <div class="row titulo_comite " id="titulo_comite">
                        <div class="col ">
                            <h3 class=" text-center mb-3">ADMINISTRACIÓN Y COMITÉ

                                <button class="btn btn-dark text-light px-3 mx-3" id="btn-agr-admin">Agregar
                                    Registro</button>
                            </h3>
                        </div>
                    </div>
                    <div class="row justify-content-center p-0" id="mnsj_elim">
                        <div class="col-lg-8 alert mt-3 text-center pb-0 fs-6" role="alert" id="eliminado">

                        </div>
                    </div>
                </div>
                <div class="col mt-3" id="list_admin">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th class="col-3">Nombre</th>
                                <th class="col-3">Correo Electrónico</th>
                                <th class="col-1">Rol</th>
                                <th class="col-1">Perfil</th>
                                <th class="col-2">Docencia</th>
                                <th class="col-1">Editar</th>
                                <th class="col-1">Eliminar</th>
                            </tr>
                        </thead>
                        <tbody id="datos_admin">

                        </tbody>
                    </table>
                </div>
            </div>

        </div>


        <div class="col" id="form_admin">
            <div class="row ">
                <div class="col">
                    <h3 class="text-center mb-5">GESTIÓN ADMINISTRATIVA</h3>
                    <form class=" g-3" method='POST' action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                        <div class="row ">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <input type='hidden' id='id_admin'></input>
                                    <label for="nom_admin" class="form-label">Nombre</label>
                                    <input type="text" class="form-control" id="nom_admin" name='nom_admin' maxlength="50">
                                </div>

                            </div>
                            <div class="col-md-6 mb-3">
                                <input type='hidden' id='id_login'></input>
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input type="text" class="form-control" id="correo" name='correo' maxlength="50">

                            </div>
                        </div>

                        <div class="row" id="box-pass" name="0">
                            <div class="col-md-6 mb-3">
                                <label for="pass" class="form-label">Contraseña</label>
                                <input type="password" class="form-control" id="pass" name='pass' maxlength="20">

                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pass2" class="form-label">Repetir Contraseña</label>
                                <input type="password" class="form-control" id="pass2" name='pass2' maxlength="20">

                            </div>
                        </div>

                        <div class="row ">
                            <div class="col-lg-6" id="col_tipo">
                                <label class="form-label mb-2" for="permiso">Tipo de Ingreso</label>
                                <select class="form-select" name="permiso" id="permiso">
                                    <option value="0" selected>Seleccione</option>
                                    <option value="1">Administrador(a)</option>
                                    <option value="2">Comité Académico</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3 mt-2">
                                <input type="button" class="btn btn-outline-dark mt-4" value="Cambiar Constraseña"
                                    id="btn_cambiar_pass">
                            </div>
                        </div>





                        <div class="row justify-content-center p-0" id="mnsj_row">
                            <div class="col-lg-8 alert  mt-3 text-center pb-0 fs-6" role="alert" id="mnsj">

                            </div>
                        </div>

                        <div class="row mt-5 justify-content-between ">
                            <div class="col-4 mb-3">
                                <button type="button" class="col-12 btn btn-dark  col-6"
                                    id="btn-ver-comite">Cancelar</button>
                            </div>
                            <div class="col-4 mb-3 ">
                                <button type="submit" class="col-12 btn btn-dark  col-6 ">Guardar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>


    </div>














    <?php
    require ('../form-doc/footer.php')
        ?>
    <script src="scripts/admin.js?v=<?= filemtime(__DIR__ . '/scripts/admin.js') ?>"></script>
    <?php
}
ob_end_flush();
?>
