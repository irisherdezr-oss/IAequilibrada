<!DOCTYPE html>
<html>
<head>
    <title>IA Equilibrada</title>
</head>
<body>

    <h1>Calculadora de IMC</h1>

    <form action="/imc" method="POST">
        @csrf

        <label>Peso (kg):</label>
        <input type="number" step="0.01" name="peso" required>

        <br><br>

        <label>Altura (m):</label>
        <input type="number" step="0.01" name="altura" required>

        <br><br>

        <button type="submit">Calcular IMC</button>
    </form>

</body>
</html>