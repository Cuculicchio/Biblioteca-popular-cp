<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
    <title>Socios</title>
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
            <form  action="servicios/procesar_socios.php" method="post">
                  
            
              <h2>Datos de socios</h2>
            
                <label for="dni">DNI:</label>
                <input type="int" name="dni" id="dni">
                <br>
                <label for="nombre">Nombre:</label>
                <input type="text" name="nombre" id="nombre">
                  <br>
                <label for="apellido">Apellido:</label>
                <input type="text" name="apellido" id="apellido">
                  <br>
                <label for="telefono">Telefono:</label>
                <input type="int" name="telefono" id="telefono">
                  <br>
                <label for="email">Direccion:</label>
                <input type="text" name="direccion" id="direccion">
                  <br>
                <input type="submit" value="Registrar socio">

            </form>
        </div>
</body>