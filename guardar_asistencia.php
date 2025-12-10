<?php
include("conexion.php");

$fecha = date("Y-m-d");

$result = $conn->query("SELECT * FROM alumnos");

while ($row = $result->fetch_assoc()) {

    $alumno_id = $row['id'];
    $campo = "estado_" . $alumno_id;

    if (isset($_POST[$campo])) {

        $estado = $_POST[$campo];

        // Evitar duplicados en la misma fecha
        $check = $conn->query("SELECT * FROM asistencia 
                               WHERE alumno_id='$alumno_id' AND fecha='$fecha'");

        if ($check->num_rows == 0) {
            $conn->query("INSERT INTO asistencia (alumno_id, fecha, estado)
                          VALUES ('$alumno_id', '$fecha', '$estado')");
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Asistencia Registrada</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef2f3;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .card {
        background: white;
        width: 450px;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
        text-align: center;
    }

    h2 {
        color: #2b6777;
        margin-bottom: 20px;
    }

    a {
        display: inline-block;
        margin-top: 20px;
        text-decoration: none;
        background: #2b6777;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: bold;
        transition: 0.3s;
    }

    a:hover {
        background: #1b4a57;
    }
</style>

</head>
<body>

<div class="card">
    <h2>✔ Asistencia registrada correctamente</h2>
    <a href='asistencia.php'>Regresar</a>
</div>

</body>
</html>
