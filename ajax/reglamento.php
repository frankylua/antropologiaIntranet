<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap/session.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../src/bootstrap/app.php';

use App\Model\Reglamento;
use App\Security\Authorization;

const REGLAMENTO_MAX_BYTES = 5242880;

function responderReglamento(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: private, no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function errorReglamento(int $status, string $code, string $message): never
{
    responderReglamento($status, ['ok'=>false, 'error'=>$code, 'mensaje'=>$message]);
}

try {
    if (!isset($_SESSION['login']) || !filter_var($_SESSION['login'], FILTER_VALIDATE_INT,
        ['options'=>['min_range'=>1]])) {
        errorReglamento(401, 'SESION_REQUERIDA', 'Debe iniciar sesión.');
    }
    if (!Authorization::hasCapability('reglamento.ver') && !Authorization::hasAny(['admin','comite','aceptado','docente'])) {
        errorReglamento(403, 'NO_AUTORIZADO', 'No tiene autorización para consultar Reglamento.');
    }
    $method = $_SERVER['REQUEST_METHOD'] ?? '';
    $op = $method === 'GET' ? ($_GET['op'] ?? '') : ($_POST['op'] ?? '');
    $model = new Reglamento();
    if ($method === 'GET' && $op === 'list') {
        responderReglamento(200, ['ok'=>true, 'datos'=>$model->listar(),
            'puedeAgregar'=>Authorization::hasAny(['admin','comite'])]);
    }
    if ($method === 'GET' && $op === 'download') {
        $id = $_GET['id'] ?? null;
        if (!is_string($id) || !ctype_digit($id) || !filter_var($id, FILTER_VALIDATE_INT,
            ['options'=>['min_range'=>1]])) errorReglamento(400, 'ID_INVALIDO', 'El documento indicado no es válido.');
        $row = $model->obtener((int)$id);
        if ($row === null) errorReglamento(404, 'NO_ENCONTRADO', 'El reglamento no existe.');
        $bytes = $row['archivo'];
        if (is_resource($bytes)) $bytes = stream_get_contents($bytes);
        if (!is_string($bytes) || strlen($bytes) < 1 || strlen($bytes) > REGLAMENTO_MAX_BYTES
            || strlen($bytes) !== (int)$row['tamanio'] || $row['mime_type'] !== 'application/pdf'
            || !str_starts_with($bytes, '%PDF-')
            || (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes) !== 'application/pdf'
            || !hash_equals((string)$row['checksum_sha256'], hash('sha256', $bytes))) {
            errorReglamento(409, 'DOCUMENTO_INCONSISTENTE', 'No fue posible verificar el documento. Contacte a Admin o Comité.');
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="reglamento-'.(int)$id.'.pdf"');
        header('Content-Length: '.strlen($bytes));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        echo $bytes;
        exit;
    }
    if ($method !== 'POST' || $op !== 'create') {
        errorReglamento(405, 'OPERACION_INVALIDA', 'La operación solicitada no está disponible.');
    }
    if (!Authorization::hasAny(['admin','comite'])) {
        errorReglamento(403, 'NO_AUTORIZADO', 'Solo Admin o Comité pueden agregar reglamentos.');
    }
    $stored = $_SESSION['csrf_reglamento'] ?? null;
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!is_array($stored) || ($stored['login'] ?? null) !== (int)$_SESSION['login']
        || !is_string($stored['token'] ?? null) || !is_string($token)
        || !preg_match('/\A[a-f0-9]{64}\z/D', $token) || !hash_equals($stored['token'], $token)) {
        errorReglamento(403, 'CSRF_INVALIDO', 'Recargue la página y vuelva a intentar; no se guardaron cambios.');
    }
    $titulo = isset($_POST['titulo']) && is_string($_POST['titulo']) ? trim($_POST['titulo']) : '';
    if (!preg_match('/\A[^\x00-\x1F\x7F]{1,180}\z/uD', $titulo)) {
        errorReglamento(422, 'TITULO_INVALIDO', 'Ingrese un título de entre 1 y 180 caracteres, sin saltos de línea.');
    }
    $file = $_FILES['pdf'] ?? null;
    if (!is_array($file) || ($file['error'] ?? null) !== UPLOAD_ERR_OK
        || !is_string($file['tmp_name'] ?? null) || !is_uploaded_file($file['tmp_name'])) {
        errorReglamento(422, 'PDF_REQUERIDO', 'Seleccione un archivo PDF; máximo 5 MiB y sujeto al límite de carga del servidor.');
    }
    $name = $file['name'] ?? null;
    if (!is_string($name) || strtolower(pathinfo($name, PATHINFO_EXTENSION)) !== 'pdf') {
        errorReglamento(422, 'PDF_INVALIDO', 'El archivo debe tener extensión .pdf y contenido PDF.');
    }
    $size = filesize($file['tmp_name']);
    if (!is_int($size) || $size < 1 || $size > REGLAMENTO_MAX_BYTES) {
        errorReglamento(422, 'PDF_TAMANIO_INVALIDO', 'Seleccione un PDF no vacío de hasta 5 MiB.');
    }
    $bytes = file_get_contents($file['tmp_name'], false, null, 0, REGLAMENTO_MAX_BYTES + 1);
    if (!is_string($bytes) || strlen($bytes) !== $size || !str_starts_with($bytes, '%PDF-')
        || (new finfo(FILEINFO_MIME_TYPE))->buffer($bytes) !== 'application/pdf') {
        errorReglamento(422, 'PDF_INVALIDO', 'El contenido recibido no corresponde a un PDF.');
    }
    $id = $model->agregar($titulo, $bytes);
    responderReglamento(201, ['ok'=>true, 'id'=>$id, 'mensaje'=>'Reglamento agregado correctamente.']);
} catch (Throwable $error) {
    error_log('[REGLAMENTO] '.get_class($error));
    errorReglamento(503, 'REGLAMENTO_NO_DISPONIBLE', 'No fue posible completar la operación. Contacte al administrador.');
}
