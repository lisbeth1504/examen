<?php 
include("conexion.php");

// Validar que el formulario fue enviado por POST
$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Verificar que existan los campos del formulario
    $nombres = isset($_POST['nombres']) ? $_POST['nombres'] : '';
    $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : '';
    $dni = isset($_POST['dni']) ? $_POST['dni'] : '';
    $edad = isset($_POST['edad']) ? $_POST['edad'] : '';
    $correo = isset($_POST['correo']) ? $_POST['correo'] : '';

    // Insertar en BD
    $sql = "INSERT INTO alumnos (nombres, apellidos, dni, edad, correo)
            VALUES ('$nombres', '$apellidos', '$dni', '$edad', '$correo')";

    if ($conn->query($sql) === TRUE) {
        $mensaje = "Alumno ingresado correctamente";
        $tipo = "success";
    } else {
        $mensaje = "Error: " . $conn->error;
        $tipo = "error";
    }

} else {
    $mensaje = "No se enviaron datos.";
    $tipo = "error";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Registro</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            width: 400px;
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to   { opacity: 1; transform: scale(1); }
        }

        .success {
            color: #2e7d32;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .error {
            color: #c62828;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .btn {
            text-decoration: none;
            display: block;
            background: #1976d2;
            padding: 12px;
            color: white;
            margin: 10px 0;
            border-radius: 8px;
            transition: 0.3s;
            font-size: 16px;
        }

        .btn:hover {
            background: #125ca1;
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="<?php echo $tipo; ?>">
            <?php echo $mensaje; ?>
        </div>

        <a class="btn" href='index.php'>Ingresar otro alumno</a>
        <a class="btn" href='asistencia.php'>Ir a tomar asistencia</a>
    </div>

</body>
</html>
