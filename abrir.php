<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Alumnos</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            width: 320px;
            text-align: center;
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        .btn {
            display: block;
            padding: 12px;
            margin: 10px 0;
            background: #1976d2;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #125ca1;
        }

        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1>Panel Principal</h1>

        <a class="btn" href="registrar.php">Registrar Alumno</a>
        <a class="btn" href="asistencia.php">Registrar Asistencia</a>
        <a class="btn" href="ver_asistencia.php">Ver Asistencias</a>
        <a class="btn" href="reporte_mensual.php">Reporte Mensual</a>

        <div class="footer">
            © <?php echo date("Y"); ?> Sistema de Registro
        </div>
    </div>

</body>
</html>
