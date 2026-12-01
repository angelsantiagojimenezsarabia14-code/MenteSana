<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
$nombreSesion = $_SESSION['usuario_nombre'] ?? '';
$emailSesion  = $_SESSION['usuario_email'] ?? '';
$rolSesion    = $_SESSION['usuario_rol'] ?? 'paciente';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Citas - MenteSana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php include 'header.php'; ?>

    <main>
        <div class="row g-4">
            <!-- Formulario CREATE -->
            <div class="col-lg-6">
                <div class="divcambio shadow-sm h-100">
                    <h2><i class="fa-solid fa-calendar-plus text-success me-2"></i>Agendar Nueva Cita</h2>
                    <p class="text-muted">Completa todos los apartados para registrar tu turno en el sistema.</p>

                    <div id="formAlertContainer"></div>

                    <form id="crudCitaForm" novalidate>
                        <div class="mb-3">
                            <label for="nombreInput" class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" class="form-control" id="nombreInput" name="nombre" value="<?= htmlspecialchars($nombreSesion) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="emailInput" class="form-label fw-bold">Correo Electrónico *</label>
                            <input type="email" class="form-control" id="emailInput" name="email" value="<?= htmlspecialchars($emailSesion) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="motivoSelect" class="form-label fw-bold">Motivo de Consulta *</label>
                            <select class="form-select" id="motivoSelect" name="motivo" required>
                                <option value="">Selecciona un motivo...</option>
                                <option value="Ansiedad y Estrés">Ansiedad y Estrés</option>
                                <option value="Estado de Ánimo / Depresión">Estado de Ánimo / Depresión</option>
                                <option value="Orientación Vocacional o Académica">Orientación Vocacional o Académica</option>
                                <option value="Terapia de Pareja o Familiar">Terapia de Pareja o Familiar</option>
                                <option value="Desarrollo Personal">Desarrollo Personal</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">Modalidad de Atención *</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="modalidad" id="modOnline" value="Online" checked>
                                <label class="form-check-label" for="modOnline">Online (Videollamada)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="modalidad" id="modPresencial" value="Presencial">
                                <label class="form-check-label" for="modPresencial">Presencial (Consultorio UTTT)</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="descripcionTextarea" class="form-label fw-bold">Descripción del Motivo *</label>
                            <textarea class="form-control" id="descripcionTextarea" name="descripcion" rows="3" placeholder="Cuéntanos brevemente cómo podemos ayudarte..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Guardar Cita
                        </button>
                    </form>
                </div>
            </div>

            <!-- Listado READ / UPDATE / DELETE -->
            <div class="col-lg-6">
                <div class="divcambio shadow-sm h-100">
                    <h2>
                        <i class="fa-solid fa-list-check text-success me-2"></i>
                        <?= ($rolSesion === 'paciente') ? 'Mis Citas Registradas' : 'Panel General de Citas' ?>
                    </h2>
                    <p class="text-muted">
                        <?= ($rolSesion === 'paciente') ? 'Consulta, modifica o cancela tus solicitudes.' : 'Administra las citas de los pacientes y actualiza su estado.' ?>
                    </p>
                    <div id="listaCitasContainer">
                        <p class="text-muted">Cargando citas...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mapa UTTT -->
        <div class="divcambio mt-4 shadow-sm">
            <h2><i class="fa-solid fa-location-dot text-danger me-2"></i>Ubicación de Atención Presencial</h2>
            <p class="text-muted mb-3">Nos encontramos ubicados a un costado de la Universidad Tecnológica de Tula-Tepeji (UTTT):</p>
            <div class="ratio ratio-21x9 rounded overflow-hidden shadow-sm">
                <iframe 
                    src="https://maps.google.com/maps?q=Universidad%20Tecnologica%20de%20Tula%20Tepeji&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </main>

    <!-- Modal para UPDATE (Editar Cita) -->
    <div class="modal fade" id="editarCitaModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarCita">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-success">Editar Cita</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editId" name="id">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Motivo de Consulta</label>
                            <select class="form-select" id="editMotivo" name="motivo" required>
                                <option value="Ansiedad y Estrés">Ansiedad y Estrés</option>
                                <option value="Estado de Ánimo / Depresión">Estado de Ánimo / Depresión</option>
                                <option value="Orientación Vocacional o Académica">Orientación Vocacional o Académica</option>
                                <option value="Terapia de Pareja o Familiar">Terapia de Pareja o Familiar</option>
                                <option value="Desarrollo Personal">Desarrollo Personal</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Modalidad</label>
                            <select class="form-select" id="editModalidad" name="modalidad">
                                <option value="Online">Online</option>
                                <option value="Presencial">Presencial</option>
                            </select>
                        </div>
                        <?php if ($rolSesion === 'admin' || $rolSesion === 'especialista'): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Estado de la Cita</label>
                            <select class="form-select" id="editEstado" name="estado">
                                <option value="Pendiente">Pendiente</option>
                                <option value="Confirmada">Confirmada</option>
                                <option value="Cancelada">Cancelada</option>
                            </select>
                        </div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Descripción</label>
                            <textarea class="form-control" id="editDescripcion" name="descripcion" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-bold">Guardar Cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const formCrear = document.getElementById('crudCitaForm');
        const alertContainer = document.getElementById('formAlertContainer');
        const listaContainer = document.getElementById('listaCitasContainer');
        const formEditar = document.getElementById('formEditarCita');
        const modalEditar = new bootstrap.Modal(document.getElementById('editarCitaModal'));

        cargarCitas();

        // CREATE via AJAX
        formCrear.addEventListener('submit', async (e) => {
            e.preventDefault();
            const datos = new FormData(formCrear);
            datos.append('accion', 'crear');

            const resp = await fetch('citas_api.php', { method: 'POST', body: datos });
            const res = await resp.json();

            if (!res.ok) {
                alertContainer.innerHTML = `<div class="alert alert-danger">${res.mensaje}</div>`;
                return;
            }

            alertContainer.innerHTML = '';
            Swal.fire('¡Cita Agendada!', res.mensaje, 'success');
            document.getElementById('motivoSelect').value = '';
            document.getElementById('descripcionTextarea').value = '';
            cargarCitas();
        });

        // READ via AJAX
        async function cargarCitas() {
            const resp = await fetch('citas_api.php?accion=listar');
            const res = await resp.json();

            if (!res.ok || res.citas.length === 0) {
                listaContainer.innerHTML = '<p class="text-muted">No hay citas registradas todavía.</p>';
                return;
            }

            listaContainer.innerHTML = res.citas.map(c => {
                const badgeColor = c.estado === 'Confirmada' ? 'bg-success' : (c.estado === 'Cancelada' ? 'bg-danger' : 'bg-warning text-dark');
                return `
                <div class="card mb-3 border-0 shadow-sm p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-success">${c.nombre_paciente}</strong>
                        <div>
                            <span class="badge bg-secondary me-1">${c.modalidad}</span>
                            <span class="badge ${badgeColor}">${c.estado}</span>
                        </div>
                    </div>
                    <small class="text-muted"><strong>Motivo:</strong> ${c.motivo} | <strong>Correo:</strong> ${c.email_paciente}</small>
                    <p class="mt-2 mb-2 small text-secondary">${c.descripcion}</p>
                    <div class="d-flex gap-2 justify-content-end">
                        <button class="btn btn-sm btn-outline-primary" onclick='abrirEditar(${JSON.stringify(c)})'>
                            <i class="fa-solid fa-pen"></i> Editar
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarCita(${c.id})">
                            <i class="fa-solid fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>`;
            }).join('');
        }

        // Abrir Modal UPDATE
        window.abrirEditar = (cita) => {
            document.getElementById('editId').value = cita.id;
            document.getElementById('editMotivo').value = cita.motivo;
            document.getElementById('editModalidad').value = cita.modalidad;
            document.getElementById('editDescripcion').value = cita.descripcion;
            const estadoInput = document.getElementById('editEstado');
            if (estadoInput) estadoInput.value = cita.estado;
            modalEditar.show();
        };

        // UPDATE via AJAX
        formEditar.addEventListener('submit', async (e) => {
            e.preventDefault();
            const datos = new FormData(formEditar);
            datos.append('accion', 'editar');

            const resp = await fetch('citas_api.php', { method: 'POST', body: datos });
            const res = await resp.json();

            if (res.ok) {
                modalEditar.hide();
                Swal.fire('Actualizado', res.mensaje, 'success');
                cargarCitas();
            } else {
                Swal.fire('Error', res.mensaje, 'error');
            }
        });

        // DELETE via AJAX + SweetAlert2
        window.eliminarCita = async (id) => {
            const confirmacion = await Swal.fire({
                title: '¿Eliminar esta cita?',
                text: 'Esta acción borrará el registro de la base de datos.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            });

            if (!confirmacion.isConfirmed) return;

            const datos = new FormData();
            datos.append('accion', 'eliminar');
            datos.append('id', id);

            const resp = await fetch('citas_api.php', { method: 'POST', body: datos });
            const res = await resp.json();

            if (res.ok) {
                Swal.fire('Eliminada', res.mensaje, 'success');
                cargarCitas();
            } else {
                Swal.fire('Error', res.mensaje, 'error');
            }
        };
    });
    </script>
</body>
</html>