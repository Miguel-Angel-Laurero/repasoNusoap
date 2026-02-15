<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Añadir Libros</title>
</head>
<body>
    <form action="TCCliente.php" method="post">
        <label for="titulo">Titulo:</label>
        <input type="text" id="titulo" name="titulo" required>
        <label for="autor">Autor:</label>
        <input type="text" id="autor" name="autor" required>
        <label for="anio">Año:</label>
        <input type="number" id="anio" name="anio" required>
        <label for="ISBN">ISBN:</label>
        <input type="number" id="ISBN" name="ISBN" required>
        <input type="submit" value="añadir Libro" name="addlibro">
    </form>
</body>
</html>