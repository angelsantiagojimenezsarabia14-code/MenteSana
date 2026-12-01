<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Especialistas - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="divcambio text-center mb-4 shadow-sm">
            <i class="fa-solid fa-user-doctor fs-1 text-success mb-2"></i>
            <h1>Nuestro Equipo de Especialistas</h1>
            <p class="text-muted">Profesionales certificados listos para acompañarte en modalidad online o presencial.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="divcambio h-100 text-center shadow-sm">
                    <i class="fa-solid fa-circle-user display-4 text-success mb-3"></i>
                    <h4>Dra. Valeria Méndez</h4>
                    <span class="badge bg-success mb-2">Psicología Clínica</span>
                    <p class="text-muted small">Especialista en manejo de ansiedad, estrés académico y terapia cognitivo-conductual.</p>
                    <a href="agendar.php" class="btn btn-outline-success btn-sm mt-2">Agendar con Valeria</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="divcambio h-100 text-center shadow-sm">
                    <i class="fa-solid fa-circle-user display-4 text-success mb-3"></i>
                    <h4>Mtro. Carlos Mendoza</h4>
                    <span class="badge bg-success mb-2">Terapia Familiar y Pareja</span>
                    <p class="text-muted small">Enfoque sistémico para resolución de conflictos, comunicación asertiva y bienestar relacional.</p>
                    <a href="agendar.php" class="btn btn-outline-success btn-sm mt-2">Agendar con Carlos</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="divcambio h-100 text-center shadow-sm">
                    <i class="fa-solid fa-circle-user display-4 text-success mb-3"></i>
                    <h4>Lic. Sofía Ramírez</h4>
                    <span class="badge bg-success mb-2">Neuropsicología y Mindfulness</span>
                    <p class="text-muted small">Acompañamiento en hábitos de sueño, regulación emocional y técnicas de atención plena.</p>
                    <a href="agendar.php" class="btn btn-outline-success btn-sm mt-2">Agendar con Sofía</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>