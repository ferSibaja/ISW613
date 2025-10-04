<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz #1</title>
</head>
<body>

    <h1>Operaciones matemáticas</h1>
    <p>Ingrese dos números para poder realizar las operaciones</p>

    <form action="printQ.php" method="post">
        <input type="text" class="form-control" name="num1" id="" placeholder="Primer número"> <br> <br>
        <input type="text" class="form-control" name="num2" id="" placeholder="Segundo número"> <br> <br>

        <select name="operacion" id="operacion" required>
            <option value="">Seleccione...</option>
            <option value="Suma">Suma </option>
            <option value="Resta">Resta</option>
            <option value="Multiplicacion">Multiplicación</option>
            <option value="Division">División</option>
        </select><br><br>

        <button type="submit" class="btn btn-primary">Submit</button>

    </form>
</body>
</html>