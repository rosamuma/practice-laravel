<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>
    <h1>Lista de estudiantes</h1>
    @foreach($studen as $est)
        <p>{{ $est->nombre }} - {{ $est->correo }}</p>
    @endforeach

    <a href="estudiantes/create">Inscribir nuevo Estudiante</a>
    <br>
    <a href="estudiantes/edit/{{$est->id}}">Editar Estudiante</a>
    <br>
    <a href="estudiantes/delete/{{$est->id}}">Eliminar Estudiante</a>

</body>
</html>