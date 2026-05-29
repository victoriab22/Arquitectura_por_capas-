<?php

require_once "../config/Conexion.php";
require_once "../model/Solicitud.php";

class SolicitudDAO {

    private $conexion;

    public function __construct() {

        $database = new Conexion();
        $this->conexion = $database->conectar();
    }

    public function insertar($solicitud) {

        $sql = "INSERT INTO solicitudes_mantenimiento
        (nombre_solicitante, dependencia, tipo_mantenimiento, descripcion, prioridad, estado, fecha_solicitud)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $solicitud->nombre_solicitante,
            $solicitud->dependencia,
            $solicitud->tipo_mantenimiento,
            $solicitud->descripcion,
            $solicitud->prioridad,
            $solicitud->estado,
            $solicitud->fecha_solicitud
        ]);
    }

    public function listar() {

        $sql = "SELECT * FROM solicitudes_mantenimiento";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {

        $sql = "SELECT * FROM solicitudes_mantenimiento WHERE id = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizar($solicitud) {

        $sql = "UPDATE solicitudes_mantenimiento SET
        nombre_solicitante=?,
        dependencia=?,
        tipo_mantenimiento=?,
        descripcion=?,
        prioridad=?,
        estado=?,
        fecha_solicitud=?
        WHERE id=?";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([
            $solicitud->nombre_solicitante,
            $solicitud->dependencia,
            $solicitud->tipo_mantenimiento,
            $solicitud->descripcion,
            $solicitud->prioridad,
            $solicitud->estado,
            $solicitud->fecha_solicitud,
            $solicitud->id
        ]);
    }

    public function eliminar($id) {

        $sql = "DELETE FROM solicitudes_mantenimiento WHERE id=?";

        $stmt = $this->conexion->prepare($sql);

        return $stmt->execute([$id]);
    }
}
?>