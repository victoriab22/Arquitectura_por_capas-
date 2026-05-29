<!DOCTYPE html>
<html>
<head>

    <title>Registrar</title>
    <link rel="stylesheet" href="../assets/estilos.css">

</head>
<body>

<div class="container">

<h1>Registrar Solicitud</h1>

<form action="../controller/solicitudController.php" method="POST">

<input type="text" name="nombre" placeholder="Nombre solicitante" required>

<input type="text" name="dependencia" placeholder="Dependencia" required>

<input type="text" name="tipo" placeholder="Tipo mantenimiento" required>

<textarea name="descripcion" placeholder="Descripción"></textarea>

<select name="prioridad">
    <option>Baja</option>
    <option>Media</option>
    <option>Alta</option>
</select>

<select name="estado">
    <option>Pendiente</option>
    <option>En proceso</option>
    <option>Finalizada</option>
</select>

<input type="date" name="fecha" required>

<button type="submit" name="guardar">Guardar</button>

</form>

</div>

</body>
</html>