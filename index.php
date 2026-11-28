<?php
// Lee los comentarios de comentarios.txt (una línea = nombre|fecha|comentario)
// Los guarda guardar.php
$archivo = __DIR__ . '/comentarios.txt';
$comentarios = [];
if (file_exists($archivo)) {
    foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linea) {
        $partes = explode('|', $linea, 3);
        if (count($partes) === 3) {
            $comentarios[] = ['nombre' => $partes[0], 'fecha' => $partes[1], 'comentario' => $partes[2]];
        }
    }
}
$comentarios = array_reverse($comentarios); // los más nuevos primero
$total = count($comentarios);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Sistema de comentarios en PHP" />
        <meta name="author" content="" />
        <title>Su opinión es importante</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Fuente -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
        <!-- Ajustes propios del nav, footer y comentarios -->
        <link href="css/custom.css" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column min-vh-100">

        <!-- ============ NAVEGACIÓN ============ -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top nav-main">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="index.php"><i class="bi-chat-heart-fill"></i> Opinión<span>+</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="index.php">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="#!">Tiendas</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Categorías</a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#!">Todas</a></li>
                                <li><hr class="dropdown-divider" /></li>
                                <li><a class="dropdown-item" href="#!">Populares</a></li>
                                <li><a class="dropdown-item" href="#!">Nuevas</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="#!">Ofertas</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contacto">Contactos</a></li>
                    </ul>
                    <a class="btn btn-outline-dark btn-comentarios" href="#comentarios">
                        <i class="bi-chat-dots-fill me-1"></i>
                        Comentarios
                        <span class="badge bg-dark text-white ms-1 rounded-pill"><?= $total ?></span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- ============ ENCABEZADO ============ -->
        <header class="bg-dark py-5">
            <div class="container px-4 px-lg-5 my-4">
                <div class="text-center text-white">
                    <h1 class="display-5 fw-bolder">Su opinión es importante</h1>
                    <p class="lead fw-normal text-white-50 mb-0">Déjenos su comentario y ayúdenos a mejorar</p>
                </div>
            </div>
        </header>

        <!-- ============ COMENTARIOS (contenido principal) ============ -->
        <main class="flex-grow-1">
            <section class="py-5">
                <div class="container px-4 px-lg-5">

                    <form action="guardar.php" method="POST">
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold">Su nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Su nombre" maxlength="50" required />
                        </div>
                        <div class="mb-3">
                            <label for="comentario" class="form-label fw-bold">Comentario</label>
                            <textarea class="form-control" id="comentario" name="comentario" rows="6" maxlength="500" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </form>

                    <span class="contador"><?= $total ?> comentario<?= $total === 1 ? '' : 's' ?></span>
                    <h2 class="h4 fw-bold mb-3" id="comentarios">Comentarios recibidos</h2>

                    <?php if ($total === 0): ?>
                        <div class="alert alert-secondary">Aún no hay comentarios. ¡Sé el primero en opinar!</div>
                    <?php endif; ?>

                    <?php foreach ($comentarios as $c): ?>
                        <div class="comentario mb-4">
                            <div class="autor">
                                <?= htmlspecialchars($c['nombre']) ?>
                                <small class="text-muted ms-2"><?= htmlspecialchars($c['fecha']) ?></small>
                            </div>
                            <div class="alert alert-success mb-0"><?= nl2br(htmlspecialchars($c['comentario'])) ?></div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </section>
        </main>

        <!-- ============ FOOTER ============ -->
        <footer class="footer-main" id="contacto">
            <div class="container px-4 px-lg-5">
                <div class="row gy-4">
                    <div class="col-lg-5">
                        <h5 class="footer-brand"><i class="bi-chat-heart-fill"></i> Opinión<span>+</span></h5>
                        <p class="mb-3">Un espacio para que comparta lo que piensa. Cada comentario nos ayuda a mejorar.</p>
                        <div class="redes">
                            <a href="#!" aria-label="Facebook"><i class="bi-facebook"></i></a>
                            <a href="#!" aria-label="Instagram"><i class="bi-instagram"></i></a>
                            <a href="#!" aria-label="Twitter"><i class="bi-twitter"></i></a>
                            <a href="#!" aria-label="WhatsApp"><i class="bi-whatsapp"></i></a>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <h6>Enlaces</h6>
                        <ul class="list-unstyled">
                            <li><a href="index.php">Inicio</a></li>
                            <li><a href="#!">Tiendas</a></li>
                            <li><a href="#!">Categorías</a></li>
                            <li><a href="#!">Ofertas</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-lg-4">
                        <h6>Contacto</h6>
                        <ul class="list-unstyled">
                            <li><i class="bi-envelope me-2"></i>contacto@ejemplo.com</li>
                            <li><i class="bi-telephone me-2"></i>(809) 000-0000</li>
                            <li><i class="bi-geo-alt me-2"></i>Santo Domingo, R.D.</li>
                        </ul>
                    </div>
                </div>
                <hr />
                <p class="copy mb-0">
                    &copy; <?= date('Y') ?> Opinión+ · Práctica de HTML, CSS, JavaScript y PHP ·
                    Plantilla <a href="https://startbootstrap.com/template/shop-homepage" target="_blank" rel="noopener">Shop Homepage</a> de Start Bootstrap
                </p>
            </div>
        </footer>

        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
    </body>
</html>
