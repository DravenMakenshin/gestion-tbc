<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión TBC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f5f5f5;
        }

        .menu-card{
            transition:0.3s;
            border-radius:15px;
            overflow:hidden;
        }

        .menu-card:hover{
            transform:scale(1.03);
            box-shadow:0 0 15px rgba(0,0,0,0.2);
        }

        .menu-img{
            height:250px;
            object-fit:cover;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="/" class="navbar-brand">
            Gestión TBC
        </a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>