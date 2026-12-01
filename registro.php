<?php
session_start();
require_once 'conexion.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$mensaje = '';
$tipoAlerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $rol      = $_POST['rol'] ?? 'paciente';

    $rolesPermitidos = ['paciente', 'especialista', 'admin'];
    if (!in_array($rol, $rolesPermitidos)) {
        $rol = 'paciente';
    }

    if (empty($nombre) || empty($email) || empty($password)) {
        $mensaje = 'Todos los campos son obligatorios.';
        $tipoAlerta = 'danger';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El formato del correo electrónico no es válido.';
        $tipoAlerta = 'danger';
    } elseif (strlen($password) < 6) {
        $mensaje = 'La contraseña debe tener al menos 6 caracteres.';
        $tipoAlerta = 'danger';
    } else {
        try {
            $stmtCheck = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmtCheck->execute([$email]);

            if ($stmtCheck->fetch()) {
                $mensaje = 'Este correo ya está registrado. Intenta iniciar sesión.';
                $tipoAlerta = 'warning';
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nombre, $email, $passwordHash, $rol]);

                $mensaje = '¡Cuenta creada con éxito! Ya puedes iniciar sesión.';
                $tipoAlerta = 'success';
            }
        } catch (PDOException $e) {
            error_log("Error en registro: " . $e->getMessage());
            $mensaje = 'Ocurrió un error al registrar el usuario. Intenta nuevamente.';
            $tipoAlerta = 'danger';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="divcambio shadow-sm">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-user-plus fs-1 text-success mb-2"></i>
                        <h1>Crear Cuenta</h1>
                        <p class="text-muted">Únete al portal de bienestar MenteSana</p>
                    </div>

                    <?php if ($mensaje): ?>
                        <div class="alert alert-<?= $tipoAlerta ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($mensaje) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="registro.php" novalidate>
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej. Ana María Gómez">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="correo@ejemplo.com">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-bold">Contraseña * (mínimo 6 caracteres)</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                        </div>

                        <div class="mb-4">
                            <label for="rol" class="form-label fw-bold">Tipo de Perfil *</label>
                            <select class="form-select" id="rol" name="rol">
                                <option value="paciente" selected>Paciente (Agendar y gestionar mis citas)</option>
                                <option value="especialista">Especialista (Gestionar citas y publicar artículos)</option>
                                <option value="admin">Administrador (Control total del portal)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">Registrarme</button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="mb-0">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>
