<!DOCTYPE html>
<html>
<head>
    <title>IA Equilibrada</title>

    <style>
        body{
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container{
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            text-align: center;
        }

        input{
            padding: 8px;
            margin: 5px;
        }

        button{
            padding: 10px 15px;
            cursor: pointer;
            border: none;
            background: #007bff;
            color: white;
            border-radius: 5px;
        }

        button:hover{
            background: #0056b3;
        }

        a button{
            margin-top: 10px;
            background: green;
        }
    </style>

</head>

<body>

<div class="container">

    <h1>Calculadora de IMC</h1>

    <form action="/imc" method="POST">
        @csrf

        <label>Peso (kg):</label>
        <input type="number" step="0.01" name="peso" required>

        <br><br>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura" required>
        <label>Fecha de nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required>

        <br><br>

        <button type="submit">Calcular IMC</button>
    </form>

    <br>

    <a href="/historial">
        <button type="button">Ver historial</button>
    </a>

</div>

</body>
</html>