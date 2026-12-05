<?php
declare(strict_types=1);

// No es un endpoint; Apache además bloquea el directorio migrations.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

$usage = 'Uso: php ' . basename(__FILE__)
    . ' [--dry-run] | --execute --database=<base> --expected-legacy=<cantidad>';
$args = array_slice($argv, 1);
if ($args === ['--help']) {
    echo $usage, PHP_EOL;
    exit;
}
$mode = 'dry-run';
$database = null;
$expected = null;
$seen = [];
foreach ($args as $arg) {
    if ($arg === '--dry-run' || $arg === '--execute') {
        $key = 'mode';
        $mode = substr($arg, 2);
    } elseif (preg_match('/\A--database=([a-zA-Z0-9_-]+)\z/D', $arg, $match)) {
        $key = 'database';
        $database = $match[1];
    } elseif (preg_match('/\A--expected-legacy=(0|[1-9][0-9]*)\z/D', $arg, $match)) {
        $key = 'expected';
        $expected = filter_var($match[1], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        if ($expected === false) { fwrite(STDERR, $usage . PHP_EOL); exit(64); }
    } else {
        fwrite(STDERR, $usage . PHP_EOL);
        exit(64);
    }
    if (isset($seen[$key])) { fwrite(STDERR, $usage . PHP_EOL); exit(64); }
    $seen[$key] = true;
}
if (($mode === 'execute' && ($database === null || $expected === null))
    || ($mode === 'dry-run' && ($database !== null || $expected !== null))) {
    fwrite(STDERR, $usage . PHP_EOL);
    exit(64);
}

try {
    require_once dirname(__DIR__) . '/src/bootstrap/app.php';
    $pdo = conexion();
    $actual = (string) $pdo->query('SELECT DATABASE()')->fetchColumn();
    if ($actual !== app_config('DB_NAME') || ($mode === 'execute' && $database !== $actual)) {
        throw new DomainException('BASE_OBJETIVO_NO_COINCIDE');
    }
    $result = $mode === 'execute'
        ? \App\Security\LegacyPasswordMigration::execute($pdo, $expected)
        : \App\Security\LegacyPasswordMigration::inspect($pdo);
    echo json_encode(['ok' => true, 'mode' => $mode, 'database' => $actual, 'result' => $result],
        JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), PHP_EOL;
} catch (Throwable $error) {
    // No volcar excepciones SQL ni trazas: pueden contener material de credenciales.
    $code = $error instanceof DomainException ? $error->getMessage() : 'MIGRACION_NO_COMPLETADA';
    fwrite(STDERR, json_encode(['ok' => false, 'code' => $code], JSON_THROW_ON_ERROR) . PHP_EOL);
    exit(1);
}
