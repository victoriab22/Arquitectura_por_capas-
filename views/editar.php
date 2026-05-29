<?php

require_once "../business/SolicitudBusiness.php";

$business = new SolicitudBusiness();

$solicitud = $business->obtenerSolicitud($_GET['id']);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Editar</title>
    <link rel="stylesheet" href="../assets/estilos.css">

</head>
<body>

<div class="container">

<h1>Editar Solicitud</h1>

<form action="../controller/solicitudController.php" method="POST">

<input type="hidden" name="id" value="<?= $solicitud['id'] ?>">

<input type="text" name="nombre"
value="<?= $solicitud['nombre_solicitante'] ?>" required>

<input type="text" name="dependencia"
value="<?= $solicitud['dependencia'] ?>" required>

<input type="text" name="tipo"
value="<?= $solicitud['tipo_mantenimiento'] ?>" required>

<textarea name="descripcion"><?= $solicitud['descripcion'] ?></textarea>

<select name="prioridad">

<option <?= $solicitud['prioridad']=="Baja"?"selected":"" ?>>Baja</option>

<option <?= $solicitud['prioridad']=="Media"?"selected":"" ?>>Media</option>

<option <?= $solicitud['prioridad']=="Alta"?"selected":"" ?>>Alta</option>

</select>

<select name="estado">

<option <?= $solicitud['estado']=="Pendiente"?"selected":"" ?>>Pendiente</option>

<option <?= $solicitud['estado']=="En proceso"?"selected":"" ?>>En proceso</option>

<option <?= $solicitud['estado']=="Finalizada"?"selected":"" ?>>Finalizada</option>

</select>

<input type="date" name="fecha"
value="<?= $solicitud['fecha_solicitud'] ?>">

<button type="submit" name="actualizar">Actualizar</button>

</form>

</div>

</body>
</html>