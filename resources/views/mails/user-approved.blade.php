<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <h2>Hola {{ $user->name }}</h2>

    <p>
        Tu cuenta ha sido <strong>aprobada</strong> correctamente.
    </p>

    <p>
        Ya puedes iniciar sesión y acceder al sistema.
    </p>

    <p>
        <a href="{{ route('login') }}">
            Iniciar sesión
        </a>
    </p>

    <br>
    <p>RH / Administración</p>
</body>
</html>
