<?php
// Gateway de archivos de public/upload/: exige sesión (misma que la app).
@session_start();
if (empty($_SESSION['rol'])) {
    http_response_code(403);
    exit('Acceso denegado');
}

$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');
$pos = strpos($uri, '/public/upload/');
$rel = $pos === false ? '' : substr($uri, $pos + strlen('/public/upload/'));

$base = realpath(__DIR__ . '/public/upload');
$ruta = ($rel === '' || strpos($rel, "\0") !== false) ? false : realpath($base . '/' . $rel);

if ($ruta === false || strpos($ruta, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($ruta)) {
    http_response_code(404);
    exit('No encontrado');
}
if (preg_match('/\.(php\d?|phtml|phar|pl|py|cgi|sh)$/i', $ruta)) {
    http_response_code(403);
    exit('Acceso denegado');
}

$mime = (new finfo(FILEINFO_MIME_TYPE))->file($ruta) ?: 'application/octet-stream';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($ruta));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private');
session_write_close();
readfile($ruta);
