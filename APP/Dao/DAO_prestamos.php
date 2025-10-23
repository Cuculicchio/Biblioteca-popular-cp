<?php
include "Db.php";

class DAO_prestamos{
    private $conn;

    public function __construct() {
        $this->conn = Db::getConnection();
    }

    public function AgregarPrestamo($fecha_prestamo, $fecha_devolucion, $multa, $cantidad_libros){
         $sql = "INSERT INTO prestamos (fecha_prestamo, fecha_devolucion, multa, cantidad_libros) 
                VALUES (:fecha_prestamo, :fecha_devolucion, :multa, :cantidad_libros)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":fecha_prestamo", $fecha_prestamo);
        $stmt->bindParam(":fecha_devolucion", $fecha_devolucion);
        $stmt->bindParam(":multa", $multa);
        $stmt->bindParam(":cantidad_libros",$cantidad_libros);

        return $stmt->execute();
    }

    public function BorrarPrestamo($id) {
        $sql = "DELETE FROM prestamos WHERE id_prestamo = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function MostrarPrestamo($id) {
        $sql = "SELECT * FROM prestamos WHERE id_pretamo = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // DEVUELVE UN REGISTRO
    }

    public function MostrarPrestamos() {
        $sql = "SELECT * FROM prestamos";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // DEVUELVE TODOS
    }

    public function ActualizarPrestamos($id, $fecha_prestamo, $fecha_devolucion, $multa, $cantidad_libros) {
        $sql = "UPDATE prestamos SET fecha_prestamo = :fecha_prestamo, fecha_devolucion = :fecha_devolucion, multa = :multa, 
        cantidad_libros = :cantidad_libros WHERE id_prestamo = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":fecha_prestamo", $fecha_prestamo);
        $stmt->bindParam(":fecha_devolucion", $fecha_devolucion);
        $stmt->bindParam(":multa", $multa);
        $stmt->bindParam(":cantidad_libros", $cantidad_libros);

        return $stmt->execute();
    }
}