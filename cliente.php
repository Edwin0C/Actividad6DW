<?php
session_start();
include 'config/db.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <title>Reserva tu Salón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-light bg-white shadow-sm px-4">
        <span class="navbar-brand">📅 Eventos & Reservas</span>
        <a href="procesar.php?accion=logout" class="btn btn-outline-dark btn-sm">Salir</a>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center mb-4 fw-light">Nuestros Salones Disponibles</h2>
        
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success text-center">¡Solicitud enviada con éxito!</div>
        <?php endif; ?>

        <div class="row">
            <?php
            $salones = $conn->query("SELECT * FROM salones WHERE estado='activo'");
            while($s = $salones->fetch_assoc()):
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height:200px;">
                        <h4><?= $s['nombre'] ?></h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted"><?= $s['descripcion'] ?></p>
                        <p><strong>Capacidad:</strong> <?= $s['capacidad'] ?> personas</p>
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalReserva<?= $s['id'] ?>">
                            Reservar Ahora
                        </button>
                    </div>
                </div>

                <div class="modal fade" id="modalReserva<?= $s['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="procesar.php" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reservar <?= $s['nombre'] ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="accion" value="reservar">
                                    <input type="hidden" name="salon_id" value="<?= $s['id'] ?>">
                                    <div class="mb-2">
                                        <label>Tu Nombre</label>
                                        <input type="text" name="nombre_cliente" class="form-control" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Fecha</label>
                                        <input type="date" name="fecha" class="form-control" min="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <label>Horario</label>
                                        <select name="horario" class="form-select">
                                            <option>Mañana (08:00 - 12:00)</option>
                                            <option>Tarde (13:00 - 18:00)</option>
                                            <option>Noche (19:00 - 23:00)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Confirmar Solicitud</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>