<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>CREAR ESTUDIANTES</h1>
    <form action="/estudiantes/store" method="post">
        @csrf
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="correo" placeholder="Correo">
        <button type="submit">Guardar</button>
    </form>
</body>
</html>