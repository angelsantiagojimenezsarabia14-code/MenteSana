<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rol = $_SESSION['usuario_rol'] ?? null;
$nombreUsuario = $_SESSION['usuario_nombre'] ?? null;
?>
<header>
    <div class="logo-container">
        <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
            <i class="fa-solid fa-brain fs-2 text-success"></i>
            <span class="fs-4 fw-bold text-success">MenteSana</span>
        </a>
    </div>
    <nav>
        <a href="index.php" class="tagmenu">Inicio</a>
        <a href="psicoeducacion.php" class="tagmenu">Psicoeducación</a>
        <a href="herramientas.php" class="tagmenu">Herramientas</a>
        <a href="especialistas.php" class="tagmenu">Especialistas</a>

        <?php if ($rol === 'paciente'): ?>
            <a href="agendar.php" class="tagmenu">Mis Citas</a>
        <?php elseif ($rol === 'especialista' || $rol === 'admin'): ?>
            <a href="agendar.php" class="tagmenu">Gestión Citas</a>
            <a href="crear_articulo.php" class="tagmenu text-success">+ Publicar Artículo</a>
        <?php else: ?>
            <a href="agendar.php" class="tagmenu">Agendar Cita</a>
        <?php endif; ?>
    </nav>

    <div class="d-flex align-items-center gap-2 flex-wrap justify-content-center">
        <?php if ($nombreUsuario): ?>
            <span class="badge bg-success py-2 px-3">
                <i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($nombreUsuario) ?> (<?= ucfirst($rol) ?>)
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm fw-bold">
                <i class="fa-solid fa-right-from-bracket"></i> Salir
            </a>
        <?php else: ?>
            <a href="login.php" class="btn btn-success btn-sm fw-bold">Iniciar Sesión</a>
            <a href="registro.php" class="btn btn-outline-primary btn-sm fw-bold">Registrarse</a>
        <?php endif; ?>

        <button id="btn_cambio" class="btn btn-outline-success btn-sm">
            <i class="fa-solid fa-moon me-1"></i> Modo Oscuro
        </button>
    </div>
</header>