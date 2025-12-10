<?php 
include("conexion.php");

$fecha = date("Y-m-d");

// Consulta corregida (soporta DATE y DATETIME)
$sql = "SELECT alumnos.nombres, alumnos.apellidos, asistencia.estado 
        FROM asistencia 
        JOIN alumnos ON asistencia.alumno_id = alumnos.id
        WHERE DATE(asistencia.fecha) = '$fecha'";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asistencia del Día</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 40px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .contenedor {
            background: white;
            width: 90%;
            max-width: 700px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-radius: 12px;
            overflow: hidden;
        }

        th {
            background: #1976d2;
            color: white;
            padding: 12px;
            font-size: 16px;
        }

        td {
            background: #fafafa;
            padding: 10px;
            font-size: 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover td {
            background: #f1f7ff;
        }

        .estado-presente {
            color: #2e7d32;
            font-weight: bold;
        }

        .estado-falta {
            color: #c62828;
            font-weight: bold;
        }

        .top-links {
            text-align: center;
            margin-bottom: 15px;
        }

        .top-links a {
            color: #1976d2;
            text-decoration: none;
            font-size: 15px;
        }

        .top-links a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>

<div class="contenedor">

    <div class="top-links">
        <a href="index.php">⟵ Volver al inicio</a>
    </div>

    <h2>Asistencia del Día (<?php echo $fecha; ?>)</h2>

    <table>
        <tr>
            <th>Alumno</th>
            <th>Estado</th>
        </tr>

        <?php 
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { 
                $claseEstado = ($row['estado'] == "Presente") ? "estado-presente" : "estado-falta";
        ?>
            <tr>
                <td><?php echo $row['nombres'] . " " . $row['apellidos']; ?></td>
                <td class="<?php echo $claseEstado; ?>">
                    <?php echo $row['estado']; ?>
                </td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='2' style='text-align:center; padding:15px;'>No hay asistencia registrada para hoy.</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
