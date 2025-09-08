<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator IF ELSE IF</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator (If Else If)</h2>
    <form method="post">
        Angka 1: <input type="number" name="num1" required><br>
        Operator (+ - * /): <input type="text" name="op" required><br>
        Angka 2: <input type="number" name="num2" required><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $op = $_POST['op'];
        $hasil = 0;

        if ($op == "+") {
            $hasil = $num1 + $num2;
        } elseif ($op == "-") {
            $hasil = $num1 - $num2;
        } elseif ($op == "*") {
            $hasil = $num1 * $num2;
        } elseif ($op == "/") {
            $hasil = ($num2 != 0) ? $num1 / $num2 : "Tidak bisa dibagi 0";
        } else {
            $hasil = "Operator tidak valid!";
        }

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
