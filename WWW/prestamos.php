<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
    <title>Prestamos</title>
</head>
<body>
   <nav class="navbar">
        <ul>
            <li><a href="Index.php">📚 Inicio</a></li>
            
            <li class="dropdown">
                <a href="#">Libros</a>
                <ul class="submenu">
                    <li><a href="libros.php">Registrar Libro</a></li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="#">Préstamos</a>
                <ul class="submenu">
                    <li><a href="prestamos.php">Registrar Préstamo</a></li>
                </ul>
            </li>
            
            <li class="dropdown">
                <a href="#">Socios</a>
                <ul class="submenu">
                    <li><a href="socios.php">Agregar Socio</a></li>
                </ul>
            </li>
        </ul>
        <div>Biblioteca Popular Coronel Pringles</div>
    </nav>
  <div class="formularios">
    <h2>Prestamos</h2>
      <form action="servicios/procesar_prestamos.php" method="post">
                  
           
          <label for="fecha_prestamo">Fecha del prestamo:</label>
          <input type="date" name="fecha_prestamo" id="fecha_prestamo">
            <br>
          <label for="fecha_devolucion">Fecha de devolucion:</label>
          <input type="date" name="fecha_devolucion" id="fecha_devolucion">
            <br>
            <label for="multa">Multa:</label>
          <input type="int" name="multa" id="multa">
            <br>
          <label for="cantidad_libros">Cantidad de libros pedidos:</label>
          <input type="int" name="cantidad_libros" id="cantidad_libros">
            <br>
          <input type="submit" value="Registrar prestamos">

      </form>
   </div>
</body>      