<?php
// Guarda cada comentario en una línea de comentarios.txt con el formato:
// nombre|fecha|comentario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Limpia saltos de línea y el separador "|" para no dañar el archivo
    $limpiar = fn($t) => str_replace(["\r", "\n", "|"], [' ', ' ', '/'], trim($t));

    $nombre = $limpiar($_POST['nombre'] ?? '');
    $comentario = $limpiar($_POST['comentario'] ?? '');

    if ($nombre !== '' && $comentario !== '') {
        $linea = $nombre . '|' . date('d/m/Y H:i') . '|' . $comentario . PHP_EOL;
        file_put_contents(__DIR__ . '/comentarios.txt', $linea, FILE_APPEND | LOCK_EX);
    }
}
header('Location: index.php');
exit;
