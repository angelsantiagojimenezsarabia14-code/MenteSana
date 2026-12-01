<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'mensaje' => 'Debes iniciar sesión para realizar esta acción.']);
    exit;
}

$usuarioId = $_SESSION['usuario_id'];
$rol       = $_SESSION['usuario_rol'] ?? 'paciente';
$accion    = $_POST['accion'] ?? $_GET['accion'] ?? '';

try {
    // 1. CREATE: Agendar nueva cita
    if ($accion === 'crear' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre      = trim($_POST['nombre'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $motivo      = trim($_POST['motivo'] ?? '');
        $modalidad   = $_POST['modalidad'] ?? 'Online';
        $descripcion = trim($_POST['descripcion'] ?? '');

        $faltantes = [];
        if ($nombre === '') $faltantes[] = 'Nombre Completo';
        if ($email === '') $faltantes[] = 'Correo Electrónico';
        if ($motivo === '') $faltantes[] = 'Motivo de Consulta';
        if ($descripcion === '') $faltantes[] = 'Descripción del Motivo';

        if (!empty($faltantes)) {
            echo json_encode([
                'ok' => false,
                'mensaje' => 'Faltan apartados obligatorios: ' . implode(', ', $faltantes)
            ]);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['ok' => false, 'mensaje' => 'El correo electrónico no tiene un formato válido.']);
            exit;
        }

        if (!in_array($modalidad, ['Online', 'Presencial'])) {
            $modalidad = 'Online';
        }

        $stmt = $pdo->prepare("INSERT INTO citas (usuario_id, nombre_paciente, email_paciente, motivo, modalidad, descripcion) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$usuarioId, $nombre, $email, $motivo, $modalidad, $descripcion]);

        echo json_encode(['ok' => true, 'mensaje' => 'Cita registrada correctamente en la base de datos.']);
        exit;
    }

    // 2. READ: Listar citas según el rol
    if ($accion === 'listar') {
        if ($rol === 'admin' || $rol === 'especialista') {
            $stmt = $pdo->query("SELECT * FROM citas ORDER BY creado_en DESC");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM citas WHERE usuario_id = ? ORDER BY creado_en DESC");
            $stmt->execute([$usuarioId]);
        }
        echo json_encode(['ok' => true, 'citas' => $stmt->fetchAll(), 'rol' => $rol]);
        exit;
    }

    // 3. UPDATE: Editar cita (modalidad, descripción y estado)
    if ($accion === 'editar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id          = (int)($_POST['id'] ?? 0);
        $motivo      = trim($_POST['motivo'] ?? '');
        $modalidad   = $_POST['modalidad'] ?? 'Online';
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado      = $_POST['estado'] ?? 'Pendiente';

        if ($id <= 0 || $motivo === '' || $descripcion === '') {
            echo json_encode(['ok' => false, 'mensaje' => 'Datos incompletos para actualizar la cita.']);
            exit;
        }

        if ($rol === 'admin' || $rol === 'especialista') {
            if (!in_array($estado, ['Pendiente', 'Confirmada', 'Cancelada'])) $estado = 'Pendiente';
            $stmt = $pdo->prepare("UPDATE citas SET motivo = ?, modalidad = ?, descripcion = ?, estado = ? WHERE id = ?");
            $stmt->execute([$motivo, $modalidad, $descripcion, $estado, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE citas SET motivo = ?, modalidad = ?, descripcion = ? WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$motivo, $modalidad, $descripcion, $id, $usuarioId]);
        }

        echo json_encode(['ok' => true, 'mensaje' => 'Cita actualizada correctamente.']);
        exit;
    }

    // 4. DELETE: Eliminar cita
    if ($accion === 'eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['ok' => false, 'mensaje' => 'ID de cita inválido.']);
            exit;
        }

        if ($rol === 'admin' || $rol === 'especialista') {
            $stmt = $pdo->prepare("DELETE FROM citas WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            $stmt = $pdo->prepare("DELETE FROM citas WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$id, $usuarioId]);
        }

        echo json_encode(['ok' => true, 'mensaje' => 'Cita eliminada correctamente.']);
        exit;
    }

    echo json_encode(['ok' => false, 'mensaje' => 'Acción no válida.']);
} catch (PDOException $e) {
    error_log("Error CRUD citas: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'Error de base de datos al procesar la solicitud.']);
}