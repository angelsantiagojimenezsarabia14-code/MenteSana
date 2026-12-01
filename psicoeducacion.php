<?php
session_start();
require_once 'conexion.php';

$rol = $_SESSION['usuario_rol'] ?? null;
$usuarioId = $_SESSION['usuario_id'] ?? null;

// Eliminar artículo si el usuario es admin o autor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['eliminar_id']) && $usuarioId) {
    $artId = (int)$_POST['eliminar_id'];
    try {
        if ($rol === 'admin') {
            $stmtDel = $pdo->prepare("DELETE FROM articulos WHERE id = ?");
            $stmtDel->execute([$artId]);
        } else {
            $stmtDel = $pdo->prepare("DELETE FROM articulos WHERE id = ? AND autor_id = ?");
            $stmtDel->execute([$artId, $usuarioId]);
        }
    } catch (PDOException $e) {
        error_log("Error eliminando artículo: " . $e->getMessage());
    }
    header('Location: psicoeducacion.php');
    exit;
}

// Consultar todos los artículos publicados con el nombre de su autor
$articulos = [];
try {
    $stmt = $pdo->query("
        SELECT a.*, u.nombre AS autor_nombre 
        FROM articulos a 
        INNER JOIN usuarios u ON a.autor_id = u.id 
        ORDER BY a.creado_en DESC
    ");
    $articulos = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error cargando artículos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psicoeducación - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="divcambio text-center mb-4 shadow-sm">
            <i class="fa-solid fa-book-open-reader fs-1 text-success mb-2"></i>
            <h1>Biblioteca de Psicoeducación</h1>
            <p class="text-muted">Artículos especializados y guías descargables para fortalecer tu salud mental.</p>
            <?php if ($rol === 'especialista' || $rol === 'admin'): ?>
                <a href="crear_articulo.php" class="btn btn-success fw-bold mt-2">
                    <i class="fa-solid fa-plus me-1"></i> Publicar Nuevo Artículo
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($articulos)): ?>
            <div class="divcambio text-center py-5 shadow-sm">
                <p class="text-muted mb-0">Aún no hay artículos publicados. Inicia sesión como <strong>Especialista</strong> o <strong>Administrador</strong> para crear el primero.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($articulos as $art): ?>
                    <div class="col-12">
                        <article class="divcambio shadow-sm">
                            <div class="row g-4 align-items-center">
                                <?php if (!empty($art['imagen_ruta']) && file_exists(__DIR__ . '/' . $art['imagen_ruta'])): ?>
                                    <div class="col-md-4">
                                        <img src="<?= htmlspecialchars($art['imagen_ruta']) ?>" alt="Portada" class="img-fluid rounded shadow-sm w-100" style="max-height: 240px; object-fit: cover;">
                                    </div>
                                    <div class="col-md-8">
                                <?php else: ?>
                                    <div class="col-12">
                                <?php endif; ?>

                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                        <div>
                                            <h2 class="mb-1"><?= htmlspecialchars($art['titulo']) ?></h2>
                                            <small class="text-muted">
                                                <i class="fa-solid fa-user-pen me-1"></i> Por <strong><?= htmlspecialchars($art['autor_nombre']) ?></strong> &bull;
                                                <i class="fa-regular fa-calendar me-1"></i> <?= date('d/m/Y', strtotime($art['creado_en'])) ?>
                                            </small>
                                        </div>

                                        <?php if ($rol === 'admin' || ($usuarioId && (int)$usuarioId === (int)$art['autor_id'])): ?>
                                            <form method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este artículo?');">
                                                <input type="hidden" name="eliminar_id" value="<?= $art['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>

                                    <div class="mt-3 text-secondary">
                                        <?= $art['contenido'] ?>
                                    </div>

                                    <?php if (!empty($art['pdf_ruta']) && file_exists(__DIR__ . '/' . $art['pdf_ruta'])): ?>
                                        <div class="mt-3 pt-2 border-top">
                                            <a href="<?= htmlspecialchars($art['pdf_ruta']) ?>" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
                                                <i class="fa-solid fa-file-pdf text-danger me-1"></i> Descargar Guía en PDF
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>