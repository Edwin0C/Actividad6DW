<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        .table td, .table th { vertical-align: middle; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4 shadow-sm sticky-top">
        <span class="navbar-brand mb-0 h1"><i class="bi bi-buildings"></i> Panel de Control</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">Hola, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></span>
            <a href="procesar.php?accion=logout" class="btn btn-outline-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container-fluid mt-4 px-4 pb-5">
        
        <div class="row mb-5">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Solicitudes de Reserva</h5>
                    </div>
                    <div class="card-body table-responsive p-0" style="min-height: 250px;">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Cliente</th>
                                    <th>Salón Solicitado</th>
                                    <th>Fecha y Horario</th>
                                    <th>Estado Actual</th>
                                    <th class="text-end pe-4">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT r.*, s.nombre as salon FROM reservas r JOIN salones s ON r.salon_id = s.id ORDER BY r.id DESC";
                                $res = $conn->query($sql);
                                
                                if($res->num_rows > 0):
                                    while($row = $res->fetch_assoc()): 
                                        $badgeColor = match($row['estado']) {
                                            'confirmada' => 'success',
                                            'rechazada' => 'danger',
                                            default => 'warning text-dark'
                                        };
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold"><?= $row['cliente_nombre'] ?></td>
                                    <td><?= $row['salon'] ?></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span><i class="bi bi-calendar3 text-muted"></i> <?= $row['fecha'] ?></span>
                                            <small class="text-muted"><i class="bi bi-clock"></i> <?= $row['horario'] ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-<?= $badgeColor ?>">
                                            <?= ucfirst($row['estado']) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                                    data-bs-toggle="dropdown" aria-expanded="false" 
                                                    data-bs-boundary="viewport">
                                                Gestionar
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                                <li>
                                                    <form action="procesar.php" method="POST">
                                                        <input type="hidden" name="accion" value="actualizar_reserva">
                                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                        <button name="estado" value="confirmada" class="dropdown-item text-success">
                                                            <i class="bi bi-check-circle-fill me-2"></i>Confirmar
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="procesar.php" method="POST">
                                                        <input type="hidden" name="accion" value="actualizar_reserva">
                                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                        <button name="estado" value="rechazada" class="dropdown-item text-danger">
                                                            <i class="bi bi-x-circle-fill me-2"></i>Rechazar
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="procesar.php" method="POST">
                                                        <input type="hidden" name="accion" value="actualizar_reserva">
                                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                        <button name="estado" value="pendiente" class="dropdown-item text-warning">
                                                            <i class="bi bi-pause-circle-fill me-2"></i>En Espera
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="procesar.php" method="POST" onsubmit="return confirm('¿Estás seguro de ELIMINAR esta reserva? Esta acción no se puede deshacer.');">
                                                        <input type="hidden" name="accion" value="eliminar_reserva">
                                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                        <button type="submit" class="dropdown-item text-danger fw-bold bg-light">
                                                            <i class="bi bi-trash-fill me-2"></i>Eliminar
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; 
                                else: ?>
                                    <tr><td colspan="5" class="text-center py-5 text-muted">No hay reservas registradas aún.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 mb-4 sticky-top" style="top: 80px; z-index: 1;">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="bi bi-plus-circle"></i> Nuevo Salón</h6>
                    </div>
                    <div class="card-body">
                        <form action="procesar.php" method="POST">
                            <input type="hidden" name="accion" value="crear_salon">
                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase fw-bold">Nombre</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej: Sala Magna" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase fw-bold">Capacidad</label>
                                <input type="number" name="capacidad" class="form-control" placeholder="Ej: 100" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted text-uppercase fw-bold">Descripción</label>
                                <textarea name="descripcion" class="form-control" rows="3" placeholder="Detalles..."></textarea>
                            </div>
                            <button class="btn btn-success w-100">Guardar Salón</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0"><i class="bi bi-list-ul"></i> Inventario de Salones</h6>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Salón</th>
                                    <th>Cap.</th>
                                    <th>Estado</th>
                                    <th class="text-end pe-4">Gestión</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $salones = $conn->query("SELECT * FROM salones");
                                while($s = $salones->fetch_assoc()):
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <strong><?= $s['nombre'] ?></strong><br>
                                        <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                            <?= $s['descripcion'] ?>
                                        </small>
                                    </td>
                                    <td><?= $s['capacidad'] ?></td>
                                    <td>
                                        <?php if($s['estado'] == 'activo'): ?>
                                            <span class="badge bg-success">Activo</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editSalon<?= $s['id'] ?>" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="procesar.php" method="POST">
                                                <input type="hidden" name="accion" value="cambiar_estado_salon">
                                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                                <input type="hidden" name="estado_actual" value="<?= $s['estado'] ?>">
                                                <?php if($s['estado'] == 'activo'): ?>
                                                    <button class="btn btn-sm btn-warning text-white" title="Ocultar Salón">
                                                        <i class="bi bi-eye-slash"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="btn btn-sm btn-success" title="Mostrar Salón">
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editSalon<?= $s['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form action="procesar.php" method="POST">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title">Editar: <?= $s['nombre'] ?></h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <input type="hidden" name="accion" value="editar_salon">
                                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                                    <div class="mb-3">
                                                        <label>Nombre</label>
                                                        <input type="text" name="nombre" class="form-control" value="<?= $s['nombre'] ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Capacidad</label>
                                                        <input type="number" name="capacidad" class="form-control" value="<?= $s['capacidad'] ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label>Descripción</label>
                                                        <textarea name="descripcion" class="form-control" rows="3"><?= $s['descripcion'] ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>