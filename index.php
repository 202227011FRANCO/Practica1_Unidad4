<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesa de Ayuda TI</title>
</head>
<body>

<h1>Reporte de Fallas</h1>

<form action="procesar.php" method="POST">

    <label>Nombre del Empleado:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Departamento:</label><br>
    <select name="departamento">
        <option>Desarrollo</option>
        <option>Marketing</option>
        <option>Recursos Humanos</option>
        <option>Dirección</option>
    </select><br><br>

    <label>Categoría del Problema:</label><br>
    <select name="categoria">
        <option>Hardware</option>
        <option>Software</option>
        <option>Redes</option>
    </select><br><br>

    <label>Descripción de la falla:</label><br>
    <textarea name="descripcion" rows="5" cols="40"></textarea><br><br>

    <input type="submit" value="Generar Ticket">

</form>

</body>
</html>