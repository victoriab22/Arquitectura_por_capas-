<?php

require_once "../business/SolicitudBusiness.php";

$business = new SolicitudBusiness();

$solicitudes = $business->listarSolicitudes();

?>

<!DOCTYPE html>
<html>
<head>

    <title>Sistema de Mantenimiento</title>
    <link rel="stylesheet" href="../assets/estilos.css">

</head>
<body>

<div class="container">

    <h1>Solicitudes de Mantenimiento</h1>

    <a href="registrar.php" class="btn">Nueva Solicitud</a>

    <table>

        <tr>
            <th>ID</th>
            <th>Solicitante</th>
            <th>Dependencia</th>
            <th>Tipo</th>
            <th>Prioridad</th>
            <th>Estado</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>

        <?php foreach($solicitudes as $s) { ?>

        <tr>

            <td><?= $s['id'] ?></td>
            <td><?= $s['nombre_solicitante'] ?></td>
            <td><?= $s['dependencia'] ?></td>
            <td><?= $s['tipo_mantenimiento'] ?></td>
            <td><?= $s['prioridad'] ?></td>
            <td><?= $s['estado'] ?></td>
            <td><?= $s['fecha_solicitud'] ?></td>

            <td>

                <a href="editar.php?id=<?= $s['id'] ?>">Editar</a>

                <a href="../controller/solicitudController.php?eliminar=<?= $s['id'] ?>"
                onclick="return confirm('¿Desea eliminar?')">
                Eliminar
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>