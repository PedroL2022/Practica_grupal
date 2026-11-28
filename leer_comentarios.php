<?php
/**
 * Backend: lectura y visualización de comentarios.
 * Formato de comentarios.txt (lo escribe guardar.php): nombre|fecha|comentario
 */

/** Devuelve los comentarios guardados, los más nuevos primero. */
function leerComentarios(string $archivo): array
{
    if (!is_file($archivo)) {
        return [];
    }

    $comentarios = [];
    foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linea) {
        $partes = explode('|', $linea, 3);
        if (count($partes) !== 3 || trim($partes[0]) === '' || trim($partes[2]) === '') {
            continue; // línea incompleta o dañada
        }
        $comentarios[] = ['nombre' => $partes[0], 'fecha' => $partes[1], 'comentario' => $partes[2]];
    }

    return array_reverse($comentarios);
}

/** Escapa el texto para que no se ejecute HTML ni JavaScript. */
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Imprime la lista de comentarios con el diseño de la plantilla. */
function mostrarComentarios(array $comentarios): void
{
    if ($comentarios === []) {
        echo '<div class="alert alert-secondary">Aún no hay comentarios. ¡Sé el primero en opinar!</div>';
        return;
    }

    foreach ($comentarios as $c) {
        echo '<div class="comentario mb-4">',
             '<div class="autor">', e($c['nombre']),
             '<small class="text-muted ms-2">', e($c['fecha']), '</small></div>',
             '<div class="alert alert-success mb-0">', e($c['comentario']), '</div>',
             '</div>', PHP_EOL;
    }
}
