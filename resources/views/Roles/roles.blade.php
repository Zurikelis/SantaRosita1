<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roles</title>
</head>
<body>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nombre</th>
    </tr>
  </thead>
  <tbody>
    @foreach($listaroles as $roles)
    <tr>
      <th scope="row">{{$roles->id_rol}}</th>
      <th>{{$roles->name}}</th>
    </tr>
    @endforeach
  </tbody>
</table>
</body>
</html>