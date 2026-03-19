<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="/estudiantes/update/{{$estudiante->id}}" method="post">
    @csrf

    <input type="text" name="nombre" placeholder="Nombre" value="{{$estudiante->nombre}}">
    <input type="text" name="correo" placeholder="Correo" value="{{$estudiante->correo}}">
    <button type="submit">Actualizar</button>


    </form>
</body>
</html>