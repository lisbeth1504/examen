<?php  
include("conexion.php");
$alumnos = $conn->query("SELECT * FROM alumnos ORDER BY apellidos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Asistencia</title>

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
            max-width: 800px;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px);}
            to   { opacity: 1; transform: translateY(0);}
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

        .btn {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: #125ca1;
        }

        .top-links {
            text-align: center;
            margin-bottom: 15px;
        }

        .top-links a {
            color: #1976d2;
            text-decoration: none;
            font-size: 15px;
            margin-right: 15px;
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

    <h2>Tomar Asistencia del Día</h2>

    <form action="guardar_asistencia.php" method="POST">

        <table>
            <tr>
                <th>Alumno</th>
                <th>Presente</th>
                <th>Falta</th>
            </tr>

            <?php while ($alumno = $alumnos->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $alumno['nombres'] . " " . $alumno['apellidos']; ?></td>
                <td><input type="radio" name="estado_<?php echo $alumno['id']; ?>" value="Presente" required></td>
                <td><input type="radio" name="estado_<?php echo $alumno['id']; ?>" value="Falta"></td>
            </tr>
            <?php } ?>

        </table>

        <button class="btn" type="submit">Guardar Asistencia</button>
    </form>

</div>

</body>
</html>
