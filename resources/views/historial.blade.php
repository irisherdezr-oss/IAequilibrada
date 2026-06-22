<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial IMC</title>

    <style>
        body{
            font-family: Arial;
            background:#f4f4f4;
            padding:20px;
        }

        .container{
            background:white;
            padding:20px;
            border-radius:10px;
            width:80%;
            margin:auto;
            text-align:center;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td{
            border:1px solid #ccc;
            padding:10px;
        }

        th{
            background:#eee;
        }

        button{
            padding:10px 15px;
            cursor:pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Historial de IMC</h1>

    <h3>
        Promedio IMC:
        {{ round($promedio, 2) }}
    </h3>

    <a href="/">
        <button>Volver</button>
    </a>

    <table>
        <tr>
            <th>Peso</th>
            <th>Altura</th>
            <th>IMC</th>
            <th>Categoría</th>
        </tr>

        @foreach($datos as $item)
        <tr>
            <td>{{ $dato->fecha_nacimiento }}</td>
            <td>{{ $item->weight }}</td>
            <td>{{ $item->height }}</td>
            <td>{{ round($item->bmi, 2) }}</td>
            <td>{{ $item->category }}</td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>