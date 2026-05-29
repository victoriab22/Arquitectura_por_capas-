<?php

require_once "../dao/SolicitudDAO.php";

class SolicitudBusiness {

    private $dao;

    public function __construct() {

        $this->dao = new SolicitudDAO();
    }

    public function guardar($solicitud) {

        return $this->dao->insertar($solicitud);
    }

    public function listarSolicitudes() {

        return $this->dao->listar();
    }

    public function obtenerSolicitud($id) {

        return $this->dao->buscarPorId($id);
    }

    public function actualizarSolicitud($solicitud) {

        return $this->dao->actualizar($solicitud);
    }

    public function eliminarSolicitud($id) {

        return $this->dao->eliminar($id);
    }
}
?>