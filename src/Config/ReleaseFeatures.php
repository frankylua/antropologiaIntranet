<?php
declare(strict_types=1);

namespace App\Config;

/** Decisión de publicación v0.1: Reportes conserva su avance y queda fuera de exposición. */
final class ReleaseFeatures
{
    public const REPORTES = false;

    public static function exigirReportesDisponibles(): void
    {
        if (self::REPORTES) return;
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Content-Type-Options: nosniff');
        echo 'Reportes no está disponible en esta versión.';
        exit;
    }
}
