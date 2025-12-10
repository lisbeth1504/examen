<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Alumno</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 35px;
            width: 380px;
            border-radius: 15px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.15);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to   { opacity: 1; transform: scale(1); }
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-size: 16px;
            color: #333;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            border-radius: 8px;
            border: 1px solid #aaa;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #1976d2;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #125ca1;
        }

        .link {
            text-align: center;
            margin-top: 15px;
        }

        .link a {
            color: #1976d2;
            text-decoration: none;
        }

        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="card">
    <h2>Registrar Alumno</h2>

    <form action="registrar.php" method="POST">
        <label>Nombres:</label>
        <input type="text" name="nombres" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <label>DNI:</label>
        <input type="text" name="dni" required>

        <label>Edad:</label>
        <input type="number" name="edad" required>

        <label>Correo:</label>
        <input type="email" name="correo">

        <button type="submit">Registrar Alumno</button>
    </form>

    <div class="link">
        <a href="index.php">⟵ Volver al inicio</a>
    </div>
</div>

</body>
</html>
