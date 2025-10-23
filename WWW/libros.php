<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel&display=swap" rel="stylesheet">
    <title>Buscar Libros</title>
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
    <h2>Registrar Libro en Inventario</h2>
    <form action="servicios/procesar_libros.php" method="post">
        
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" required>

        <label for="autor">Autor del libro:</label>
        <input type="text" name="autor" id="autor" required>

        <label for="editorial">Editorial:</label>
        <input type="text" name="editorial" id="editorial">

        <label for="anio_publicacion">Año de publicación:</label>
        <input type="int" name="anio_publicacion" id="anio_publicacion" min="1000" max="9999">

        <input type="submit" value="Registrar libro">
    </form>
</div>
</body>