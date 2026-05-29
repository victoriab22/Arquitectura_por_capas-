<?php

require_once "../business/SolicitudBusiness.php";
require_once "../model/Solicitud.php";

$business = new SolicitudBusiness();

if(isset($_POST['guardar'])) {

    $solicitud = new Solicitud();

    $solicitud->nombre_solicitante = $_POST['nombre'];
    $solicitud->dependencia = $_POST['dependencia'];
    $solicitud->tipo_mantenimiento = $_POST['tipo'];
    $solicitud->descripcion = $_POST['descripcion'];
    $solicitud->prioridad = $_POST['prioridad'];
    $solicitud->estado = $_POST['estado'];
    $solicitud->fecha_solicitud = $_POST['fecha'];

    $business->guardar($solicitud);

    header("Location: ../views/index.php");
}

if(isset($_POST['actualizar'])) {

    $solicitud = new Solicitud();

    $solicitud->id = $_POST['id'];
    $solicitud->nombre_solicitante = $_POST['nombre'];
    $solicitud->dependencia = $_POST['dependencia'];
    $solicitud->tipo_mantenimiento = $_POST['tipo'];
    $solicitud->descripcion = $_POST['descripcion'];
    $solicitud->prioridad = $_POST['prioridad'];
    $solicitud->estado = $_POST['estado'];
    $solicitud->fecha_solicitud = $_POST['fecha'];

    $business->actualizarSolicitud($solicitud);

    header("Location: ../views/index.php");
}

if(isset($_GET['eliminar'])) {

    $business->eliminarSolicitud($_GET['eliminar']);

    header("Location: ../views/index.php");
}
?>