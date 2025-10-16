<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // 1. Buscar en estudiantes
    $stmt = $conn->prepare("SELECT id_estudiante AS id, nombre, id_rol 
                             FROM estudiantes 
                             WHERE usuario = ? AND `contraseña` = ?");
    $stmt->bind_param("ss", $usuario, $contrasena);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['id_estudiante'] = $row['id'];
        $_SESSION['nombre'] = $row['nombre'];
        $_SESSION['rol'] = $row['id_rol'];

        header("Location: voto.php");
        exit();
    }

    // 2. Buscar en administrativos
    $stmt = $conn->prepare("SELECT id_admin AS id, nombre, id_rol 
                             FROM administrativos 
                             WHERE usuario = ? AND `contraseña` = ?");
    $stmt->bind_param("ss", $usuario, $contrasena);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['id_admin'] = $row['id'];
        $_SESSION['nombre'] = $row['nombre'];
        $_SESSION['rol'] = $row['id_rol'];

        header("Location: administrativos.php");
        exit();
    }

    // Si no encontró nada
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eleccion_Personero_Login</title>
    <link rel="stylesheet" href="assets/CSS/estilos.css">
</head>
<body>
    <main>           
        <div class="contenedor__todo">
            <div class="caja__titulo">
                <h3><br> BIENVENIDO A TU VOTO VIRTUAL</br></h3>
            </div>
            <div class="contenedor__trasero">
                <div class="caja__trasera__login">
                   <h2><br>CIVIX</br></h2>
                   <p>Porque cada decisión empieza contigo.</p>
                </div>
                <div class="contenedor__login">                    
                    <form action="login.php" method="POST" class="formulario_login">
                       <h2>Iniciar Sesión</h2>
                       <input type="text" name="usuario" placeholder="Usuario" required>
                       <input type="password" name="contrasena" placeholder="Contraseña" required>
                    <button type="submit" class="btn-login">Entrar</button>
                     </form>

                </div>
            </div>
        </div> 
    </main>
</body>
</html>
