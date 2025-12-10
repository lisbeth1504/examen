<?php
include("conexion.php");

// Obtener mes seleccionado
$mes = isset($_GET['mes']) ? $_GET['mes'] : date("Y-m");

// Obtener año y mes por separado
list($anio, $mes_num) = explode("-", $mes);

// Consulta para traer todos los alumnos
$alumnos = $conn->query("SELECT * FROM alumnos ORDER BY apellidos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Mensual de Asistencia</title>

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

        .contenedor {
            background: white;
            width: 95%;
            max-width: 900px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 30px;
        }

        form {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-size: 18px;
            color: #333;
            font-weight: bold;
        }

        input[type="month"] {
            padding: 8px;
            font-size: 16px;
            border-radius: 8px;
            border: 1px solid #aaa;
            margin-left: 10px;
        }

        button {
            padding: 10px 20px;
            background: #1976d2;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            margin-left: 10px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #125ca1;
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
            text-align: center;
        }

        tr:hover td {
            background: #f1f7ff;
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

    <h2>Reporte Mensual de Asistencia</h2>

    <form method="GET" action="">
        <label>Seleccionar Mes:</label>
        <input type="month" name="mes" value="<?php echo $mes; ?>">
        <button type="submit">Consultar</button>
    </form>

    <table>
        <tr>
            <th>Alumno</th>
            <th>Presente</th>
            <th>Falta</th>
        </tr>

        <?php
        while ($alumno = $alumnos->fetch_assoc()) {
            $id = $alumno['id'];

            // Contar presentes
            $sqlP = $conn->query("
                SELECT COUNT(*) AS total 
                FROM asistencia 
                WHERE alumno_id='$id' 
                AND estado='Presente'
                AND MONTH(fecha)='$mes_num'
                AND YEAR(fecha)='$anio'
            ");
            $presentes = $sqlP->fetch_assoc()['total'];

            // Contar faltas
            $sqlF = $conn->query("
                SELECT COUNT(*) AS total 
                FROM asistencia 
                WHERE alumno_id='$id' 
                AND estado='Falta'
                AND MONTH(fecha)='$mes_num'
                AND YEAR(fecha)='$anio'
            ");
            $faltas = $sqlF->fetch_assoc()['total'];
        ?>

        <tr>
            <td><?php echo $alumno['nombres'] . " " . $alumno['apellidos']; ?></td>
            <td><?php echo $presentes; ?></td>
            <td><?php echo $faltas; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>
