<?php
// Guarda cada comentario en una línea de comentarios.txt con el formato:
// nombre|fecha|comentario
date_default_timezone_set('America/Santo_Domingo');

const MAX_NOMBRE = 50;
const MAX_COMENTARIO = 500;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpia saltos de línea y el separador "|" para no dañar el archivo
    $limpiar = fn($t) => str_replace(["\r", "\n", "|"], [' ', ' ', '/'], trim((string) $t));

    $nombre = mb_substr($limpiar($_POST['nombre'] ?? ''), 0, MAX_NOMBRE);
    $comentario = mb_substr($limpiar($_POST['comentario'] ?? ''), 0, MAX_COMENTARIO);

    if (mb_strlen($nombre) >= 2 && mb_strlen($comentario) >= 3) {
        $linea = $nombre . '|' . date('d/m/Y H:i') . '|' . $comentario . PHP_EOL;
        file_put_contents(__DIR__ . '/comentarios.txt', $linea, FILE_APPEND | LOCK_EX);
    }
}

// Recarga la página y baja directo a la lista de comentarios
header('Location: index.php#comentarios');
exit;