<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Multiplicar Dinámica</title>
    <style>
        table {
            border-collapse: collapse;
            width: 250px;
            margin: 20px 0;
            font-family: Arial, sans-serif;
        }
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: center;
        }
        .fila-par {
            background-color: #e0e0e0;
        }
        .fila-impar {
            background-color: #ffffff;
        }
        .error {
            color: red;
            font-weight: bold;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>

    <h1>Generador de Tablas de Multiplicar</h1>

    <?php
    $numero = 7;

    if ($numero < 1 || $numero > 12) {
        echo "<p class='error'>Error: El número definido ($numero) debe estar entre 1 y 12.</p>";
    } else {
        echo "<h3>Tabla del $numero</h3>";
        echo "<table>";

        for ($i = 1; $i <= 10; $i++) {
            if ($i % 2 == 0) {
                $clase_css = "fila-par";
            } else {
                $clase_css = "fila-impar";
            }

            echo "<tr class='$clase_css'>";
            echo "<td>$numero x $i</td>";
            echo "<td>" . ($numero * $i) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>
