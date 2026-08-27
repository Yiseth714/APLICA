<?php
require 'x.php';

$id = $_GET['id'];
$stmt = $conexion->prepare("SELECT * FROM qr2 WHERE id = ?");
$stmt->execute(array($id));
$reg = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detalle del Registro</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Detalle del Registro</h2>

    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Movil</th>
                <th>RH</th>
                <th>EPS</th>
                <th>ARL</th>
                <th>Afecciones</th>
                <th>Medicamentos</th>
                <th>Alergias</th>
                <th>Contacto de Emergencia</th>
                <th>Numero del Contacto</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th><?php echo $reg['id']; ?></th>
                <th><?php echo $reg['nombre']; ?></th>
                <th><?php echo $reg['apellido']; ?></th>
                <th><?php echo $reg['movil']; ?></th>
                <th><?php echo $reg['rh']; ?></th>
                <th><?php echo $reg['eps']; ?></th>
                <th><?php echo $reg['arl']; ?></th>
                <th><?php echo $reg['afecciones']; ?></th>
                <th><?php echo $reg['medicamentos']; ?></th>
                <th><?php echo $reg['alergias']; ?></th>
                <th><?php echo $reg['contacto_emergencia']; ?></th>
                <th><?php echo $reg['movil_contacto']; ?></th>
            </tr>
        </tbody>
    </table>
</body>

</html>