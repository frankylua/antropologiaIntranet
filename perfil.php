<?php
declare(strict_types=1);

// Ruta heredada retirada; los perfiles vigentes conservan sus propios permisos.
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
echo 'Esta página ya no está disponible. Abra «Mi perfil» desde el menú de la intranet.';
