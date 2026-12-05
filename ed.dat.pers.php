<?php
declare(strict_types=1);

// Ruta heredada retirada; la edición vigente se realiza desde la ficha autorizada.
http_response_code(410);
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
echo 'Esta página ya no está disponible. Edite sus datos desde la ficha accesible en el menú de la intranet.';
