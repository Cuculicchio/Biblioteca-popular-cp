<?php

include "Db.php";

class DAO_libros{
    private $conn;

    public function __construct(){
        $this->conn = Db::getConnection();
    }

    public function AgregarLibro($titulo, $autor, $editorial, $anio_publicacion){
         $sql = "INSERT INTO libros (titulo, autor, editorial, anio_publicacion) 
                VALUES (:titulo, :autor, :editorial, :anio_publicacion)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":autor", $autor);
        $stmt->bindParam(":editorial", $editorial);
        $stmt->bindParam(":anio_publicacion",$anio_publicacion);

        return $stmt->execute();
    }

    public function BorrarLibro($id) {
        $sql = "DELETE FROM libro WHERE id_libro = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function MostrarLibro($id) {
        $sql = "SELECT * FROM libros WHERE id_libro = :id";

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

    public function ActualizarLibro($id, $titulo, $autor, $editorial, $anio_publicacion) {
        $sql = "UPDATE libros SET titulo = :titulo, autor = :autor, editorial = :editorial, 
        anio_publicacion = :anio_publicacion WHERE id_libro = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":autor", $autor);
        $stmt->bindParam(":editorial", $editorial);
        $stmt->bindParam(":anio_publicacion", $anio_publicacion);

        return $stmt->execute();
    }

}