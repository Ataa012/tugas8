<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator FUNCTION</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator (Function)</h2>
    <form method="post">
        Angka 1: <input type="number" name="num1" required><br>
        Operator (+ - * /): <input type="text" name="op" required><br>
        Angka 2: <input type="number" name="num2" required><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    function kalkulator($a, $b, $op) {
        switch ($op) {
            case "+": return $a + $b;
            case "-": return $a - $b;
            case "*": return $a * $b;
            case "/": return ($b != 0) ? $a / $b : "Tidak bisa dibagi 0";
            default: return "Operator tidak valid!";
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $op = $_POST['op'];

        $hasil = kalkulator($num1, $num2, $op);
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
