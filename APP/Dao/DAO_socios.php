<?php
include "Db.php";


class DAO_socios {
    private $conn;

    public function __construct() {
        $this->conn = Db::getConnection(); // CORREGIDO
    }

    public function AgregarSocio($nombre, $apellido, $dni, $telefono, $direc) {
        $sql = "INSERT INTO socios (dni, nombre, apellido, telefono, direccion) 
                VALUES (:dni, :nombre, :apellido, :telefono, :direccion)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":dni", $dni);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":apellido", $apellido);
        $stmt->bindParam(":direccion", $direc);
        $stmt->bindParam(":telefono", $telefono);

        return $stmt->execute();
    }

    public function BorrarSocio($id) {
        $sql = "DELETE FROM socios WHERE id_socios = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function MostrarSocio($id) {
        $sql = "SELECT * FROM socios WHERE id_socios = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // DEVUELVE UN REGISTRO
    }

    public function MostrarSocios() {
        $sql = "SELECT * FROM socios";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // DEVUELVE TODOS
    }

    public function ActualizarSocio($id, $nombre, $apellido, $dni, $telefono, $direc) {
        $sql = "UPDATE socios 
                SET dni = :dni, nombre = :nombre, apellido = :apellido, 
                    direccion = :direccion, telefono = :telefono 
                WHERE id_socios = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":dni", $dni);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":apellido", $apellido);
        $stmt->bindParam(":direccion", $direc);
        $stmt->bindParam(":telefono", $telefono);

        return $stmt->execute();
    }
}
