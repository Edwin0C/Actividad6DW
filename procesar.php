<?php
session_start();
include 'config/db.php';

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

// 1. LOGIN
if ($accion == 'login') {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Simulación simple de auth
    $sql = "SELECT * FROM usuarios WHERE email='$email' AND password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['usuario'] = $user;
        if($user['rol'] == 'admin') header("Location: admin.php");
        else header("Location: cliente.php");
    } else {
        $_SESSION['usuario'] = ['nombre' => 'Cliente Invitado', 'rol' => 'cliente'];
        header("Location: cliente.php");
    }
}

// 2. CREAR RESERVA (Cliente)
if ($accion == 'reservar') {
    $salon_id = $_POST['salon_id'];
    $cliente = $_POST['nombre_cliente'];
    $fecha = $_POST['fecha'];
    $horario = $_POST['horario'];

    // Validar disponibilidad
    $check = "SELECT * FROM reservas WHERE salon_id='$salon_id' AND fecha='$fecha' AND estado!='rechazada'";
    if ($conn->query($check)->num_rows > 0) {
        echo "<script>alert('Salón no disponible en esa fecha'); window.location='cliente.php';</script>";
    } else {
        $sql = "INSERT INTO reservas (salon_id, cliente_nombre, fecha, horario) VALUES ('$salon_id', '$cliente', '$fecha', '$horario')";
        $conn->query($sql);
        header("Location: cliente.php?msg=reservado");
    }
}

// 3. GESTIONAR RESERVA (Admin)
if ($accion == 'actualizar_reserva') {
    $id = $_POST['id'];
    $estado = $_POST['estado'];
    $conn->query("UPDATE reservas SET estado='$estado' WHERE id='$id'");
    header("Location: admin.php");
}

// 4. ELIMINAR RESERVA (Admin - NUEVO)
if ($accion == 'eliminar_reserva') {
    $id = $_POST['id'];
    $conn->query("DELETE FROM reservas WHERE id='$id'");
    header("Location: admin.php?msg=eliminado");
}

// 5. CREAR SALÓN (Admin)
if ($accion == 'crear_salon') {
    $nombre = $_POST['nombre'];
    $capacidad = $_POST['capacidad'];
    $desc = $_POST['descripcion'];
    $conn->query("INSERT INTO salones (nombre, descripcion, capacidad) VALUES ('$nombre', '$desc', '$capacidad')");
    header("Location: admin.php");
}

// 6. EDITAR SALÓN (Admin)
if ($accion == 'editar_salon') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $capacidad = $_POST['capacidad'];
    $descripcion = $_POST['descripcion'];
    
    $sql = "UPDATE salones SET nombre='$nombre', capacidad='$capacidad', descripcion='$descripcion' WHERE id='$id'";
    $conn->query($sql);
    header("Location: admin.php?msg=editado");
}

// 7. CAMBIAR ESTADO SALÓN (Admin)
if ($accion == 'cambiar_estado_salon') {
    $id = $_POST['id'];
    $estado_actual = $_POST['estado_actual'];
    $nuevo_estado = ($estado_actual == 'activo') ? 'inactivo' : 'activo';
    $conn->query("UPDATE salones SET estado='$nuevo_estado' WHERE id='$id'");
    header("Location: admin.php");
}

// 8. LOGOUT
if ($accion == 'logout') {
    session_destroy();
    header("Location: index.php");
}
?>