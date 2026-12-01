<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herramientas de Bienestar - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="divcambio text-center mb-4 shadow-sm">
            <i class="fa-solid fa-toolbox fs-1 text-success mb-2"></i>
            <h1>Herramientas de Autocuidado</h1>
            <p class="text-muted">Ejercicios prácticos para reducir el estrés y regular tus emociones en el día a día.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="divcambio h-100 shadow-sm">
                    <h3><i class="fa-solid fa-wind text-success me-2"></i>Respiración 4-7-8</h3>
                    <p class="text-muted">Técnica rápida para calmar el sistema nervioso ante momentos de ansiedad:</p>
                    <ol class="text-secondary">
                        <li>Inhala profundamente por la nariz durante <strong>4 segundos</strong>.</li>
                        <li>Mantén el aire en tus pulmones durante <strong>7 segundos</strong>.</li>
                        <li>Exhala lentamente por la boca durante <strong>8 segundos</strong>.</li>
                    </ol>
                </div>
            </div>

            <div class="col-md-6">
                <div class="divcambio h-100 shadow-sm">
                    <h3><i class="fa-solid fa-eye text-success me-2"></i>Técnica de Anclaje 5-4-3-2-1</h3>
                    <p class="text-muted">Ideal para volver al momento presente cuando sientes saturación mental:</p>
                    <ul class="text-secondary mb-0">
                        <li><strong>5</strong> cosas que puedas ver a tu alrededor.</li>
                        <li><strong>4</strong> cosas que puedas tocar físicamente.</li>
                        <li><strong>3</strong> sonidos distintos que puedas escuchar.</li>
                        <li><strong>2</strong> olores que puedas percibir.</li>
                        <li><strong>1</strong> cosa positiva que reconozcas en ti hoy.</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>