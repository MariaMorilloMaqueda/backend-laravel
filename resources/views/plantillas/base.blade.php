<!DOCTYPE html>
<html xmlns='http://www.w3.org/1999/xhtml' lang='es'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'ZONA PÚBLICA')</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}" />
</head>
<body>
    @yield('contenido')
</body>
</html>