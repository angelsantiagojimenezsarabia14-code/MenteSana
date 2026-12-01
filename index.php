<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <section class="divcambio text-center py-5 shadow-sm">
            <i class="fa-solid fa-heart-pulse text-success display-4 mb-3"></i>
            <h1 class="fw-bold">Bienvenido a MenteSana</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                Tu espacio seguro de psicoeducación, herramientas prácticas de bienestar emocional y acompañamiento profesional.
            </p>
            <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                <a href="agendar.php" class="btn btn-success btn-lg fw-bold">
                    <i class="fa-solid fa-calendar-check me-2"></i>Agendar una Cita
                </a>
                <a href="psicoeducacion.php" class="btn btn-outline-success btn-lg fw-bold">
                    <i class="fa-solid fa-book-open me-2"></i>Explorar Recursos
                </a>
            </div>
        </section>

        <section class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="divcambio h-100 text-center">
                    <i class="fa-solid fa-brain fs-1 text-success mb-3"></i>
                    <h3>Psicoeducación</h3>
                    <p class="text-muted">Artículos respaldados por especialistas y guías descargables en PDF para comprender tus emociones.</p>
                    <a href="psicoeducacion.php" class="btn btn-sm btn-outline-success mt-2">Leer artículos</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="divcambio h-100 text-center">
                    <i class="fa-solid fa-toolbox fs-1 text-success mb-3"></i>
                    <h3>Herramientas</h3>
                    <p class="text-muted">Ejercicios de respiración guiada, técnicas de relajación y recursos de autocuidado diario.</p>
                    <a href="herramientas.php" class="btn btn-sm btn-outline-success mt-2">Ir a herramientas</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="divcambio h-100 text-center">
                    <i class="fa-solid fa-user-doctor fs-1 text-success mb-3"></i>
                    <h3>Especialistas</h3>
                    <p class="text-muted">Conoce a nuestro equipo de psicólogos clínicos y agenda atención online o presencial.</p>
                    <a href="especialistas.php" class="btn btn-sm btn-outline-success mt-2">Ver directorio</a>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>