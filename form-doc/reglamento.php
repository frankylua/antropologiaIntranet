<?php
require_once __DIR__ . '/../src/bootstrap/session.php';
use App\Security\Authorization;

ob_start();
if (strlen(session_id()) < 1) {
    session_start();//Validamos si existe o no la sesión
}
require_once __DIR__ . '/../src/bootstrap/app.php';
if (!Authorization::hasCapability('reglamento.ver') && !Authorization::hasAny(['admin', 'comite', 'aceptado', 'docente'])) {
    header('Location:../index.php');
} else {
    $puedeAgregar = Authorization::hasAny(['admin', 'comite']);
    if ($puedeAgregar) {
        $guardado = $_SESSION['csrf_reglamento'] ?? null;
        if (!is_array($guardado) || ($guardado['login'] ?? null) !== (int)($_SESSION['login'] ?? 0)
            || !is_string($guardado['token'] ?? null)
            || !preg_match('/\A[a-f0-9]{64}\z/D', $guardado['token'])) {
            $_SESSION['csrf_reglamento'] = ['login'=>(int)($_SESSION['login'] ?? 0), 'token'=>bin2hex(random_bytes(32))];
        }
    }
    require ('header.php');
    ?>
    <div class="container mt-5">
        <div class="row m mb-5">
            <div class="col">
                <h3 class="text-center mb-5"> REGLAMENTO DOCTORADO </h3>
                <div id="reglamento-app" data-endpoint="<?= htmlspecialchars(RUTA . 'ajax/reglamento.php', ENT_QUOTES, 'UTF-8') ?>">
                    <div id="reglamento-mensaje" class="alert" role="status" tabindex="-1" hidden></div>
                    <?php if ($puedeAgregar): ?>
                    <div class="mb-3 text-end">
                        <button type="button" id="reglamento-agregar" class="btn btn-dark" aria-expanded="false" aria-controls="reglamento-form">Agregar</button>
                    </div>
                    <form id="reglamento-form" class="border rounded p-3 mb-4" enctype="multipart/form-data" hidden>
                        <input type="hidden" id="reglamento-csrf" value="<?= htmlspecialchars($_SESSION['csrf_reglamento']['token'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="mb-3">
                            <label for="reglamento-titulo" class="form-label">Título</label>
                            <input id="reglamento-titulo" name="titulo" type="text" class="form-control" maxlength="180" required>
                        </div>
                        <div class="mb-3">
                            <label for="reglamento-pdf" class="form-label">Archivo PDF</label>
                            <input id="reglamento-pdf" name="pdf" type="file" class="form-control" accept=".pdf,application/pdf" aria-describedby="reglamento-limite" required>
                            <div id="reglamento-limite" class="form-text">PDF de hasta 5 MiB, sujeto al límite de carga del servidor.</div>
                        </div>
                        <button type="submit" id="reglamento-guardar" class="btn btn-dark">Guardar</button>
                        <button type="button" id="reglamento-cancelar" class="btn btn-outline-secondary">Cancelar</button>
                    </form>
                    <?php endif; ?>
                    <p id="reglamento-vacio" class="text-muted" hidden>No hay reglamentos publicados.</p>
                    <ul id="reglamento-lista" class="list-group" aria-label="Reglamentos disponibles"></ul>
                </div>
            </div>
        </div>
    </div>
    <?php
    require ('footer.php');
    ?><script src="<?= htmlspecialchars(RUTA . 'form-doc/scripts/reglamento.js', ENT_QUOTES, 'UTF-8') ?>?v=<?= filemtime(__DIR__ . '/scripts/reglamento.js') ?>"></script><?php
}
ob_end_flush();
?>
