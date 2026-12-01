<?php
session_start();
require_once 'conexion.php';

// Protección RBAC: Solo especialistas y administradores pueden publicar
$rol = $_SESSION['usuario_rol'] ?? null;
if (!isset($_SESSION['usuario_id']) || ($rol !== 'especialista' && $rol !== 'admin')) {
    header('Location: index.php');
    exit;
}

$mensaje = '';
$tipoAlerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo    = trim($_POST['titulo'] ?? '');
    $contenido = trim($_POST['contenido'] ?? '');
    $autorId   = $_SESSION['usuario_id'];

    if ($titulo === '' || $contenido === '') {
        $mensaje = 'El título y el contenido del artículo son obligatorios.';
        $tipoAlerta = 'danger';
    } else {
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $imagenRuta = null;
        $pdfRuta    = null;
        $errorArchivo = '';

        // 1. Validación y subida de Imagen (Opcional, máx 3MB)
        if (!empty($_FILES['imagen']['name'])) {
            $extImg = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $permitidasImg = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($extImg, $permitidasImg)) {
                $errorArchivo = 'Formato de imagen no válido. Usa JPG, PNG o WEBP.';
            } elseif ($_FILES['imagen']['size'] > 3 * 1024 * 1024) {
                $errorArchivo = 'La imagen supera el tamaño máximo permitido (3 MB).';
            } else {
                $nombreImg = 'img_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $extImg;
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $nombreImg)) {
                    $imagenRuta = 'uploads/' . $nombreImg;
                } else {
                    $errorArchivo = 'No se pudo guardar la imagen en el servidor.';
                }
            }
        }

        // 2. Validación y subida de PDF (Opcional, máx 5MB)
        if ($errorArchivo === '' && !empty($_FILES['pdf']['name'])) {
            $extPdf = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));
            if ($extPdf !== 'pdf') {
                $errorArchivo = 'El archivo adjunto debe estar en formato PDF.';
            } elseif ($_FILES['pdf']['size'] > 5 * 1024 * 1024) {
                $errorArchivo = 'El PDF supera el tamaño máximo permitido (5 MB).';
            } else {
                $nombrePdf = 'guia_' . time() . '_' . bin2hex(random_bytes(4)) . '.pdf';
                if (move_uploaded_file($_FILES['pdf']['tmp_name'], $uploadDir . $nombrePdf)) {
                    $pdfRuta = 'uploads/' . $nombrePdf;
                } else {
                    $errorArchivo = 'No se pudo guardar el archivo PDF.';
                }
            }
        }

        if ($errorArchivo !== '') {
            $mensaje = $errorArchivo;
            $tipoAlerta = 'danger';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO articulos (autor_id, titulo, contenido, imagen_ruta, pdf_ruta) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$autorId, $titulo, $contenido, $imagenRuta, $pdfRuta]);

                $mensaje = '¡Artículo publicado exitosamente! Ya es visible en Psicoeducación.';
                $tipoAlerta = 'success';
            } catch (PDOException $e) {
                error_log("Error al guardar artículo: " . $e->getMessage());
                $mensaje = 'Error de base de datos al publicar el artículo.';
                $tipoAlerta = 'danger';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publicar Artículo - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Summernote WYSIWYG CSS -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="divcambio shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <h1 class="mb-1"><i class="fa-solid fa-pen-to-square text-success me-2"></i>Publicar Recurso Psicoeducativo</h1>
                            <p class="text-muted mb-0">Redacta contenido enriquecido y adjunta material visual o guías descargables en PDF.</p>
                        </div>
                        <a href="psicoeducacion.php" class="btn btn-outline-secondary btn-sm">Ver Artículos</a>
                    </div>

                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?= $tipoAlerta ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($mensaje) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="crear_articulo.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="titulo" class="form-label fw-bold">Título del Artículo *</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" required placeholder="Ej. Estrategias efectivas para manejar la ansiedad académica">
                        </div>

                        <div class="mb-3">
                            <label for="summernote" class="form-label fw-bold">Contenido Enriquecido *</label>
                            <textarea id="summernote" name="contenido" required></textarea>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="imagen" class="form-label fw-bold">Imagen de Portada (JPG, PNG, WEBP - Máx. 3MB)</label>
                                <input class="form-control" type="file" id="imagen" name="imagen" accept=".jpg,.jpeg,.png,.webp">
                            </div>
                            <div class="col-md-6">
                                <label for="pdf" class="form-label fw-bold">Guía Descargable (PDF - Máx. 5MB)</label>
                                <input class="form-control" type="file" id="pdf" name="pdf" accept=".pdf">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                            <i class="fa-solid fa-cloud-arrow-up me-2"></i>Publicar Artículo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

    <!-- jQuery y Summernote JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                placeholder: 'Escribe aquí el desarrollo del artículo con negritas, listas, subtítulos o enlaces...',
                tabsize: 2,
                height: 260,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });
    </script>
</body>
</html>