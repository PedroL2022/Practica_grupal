<?php
// Devuelve los comentarios en JSON (los más nuevos primero).
// Lo usa js/app.js para actualizar la lista automáticamente.
require_once __DIR__ . '/leer_comentarios.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(leerComentarios(__DIR__ . '/comentarios.txt'), JSON_UNESCAPED_UNICODE);