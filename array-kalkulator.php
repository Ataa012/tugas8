<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator ARRAY MAP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator (Array Map)</h2>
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
        $op = $_POST['op'];`

        $ops = [
            "+" => fn($a, $b) => $a + $b,
            "-" => fn($a, $b) => $a - $b,
            "*" => fn($a, $b) => $a * $b,
            "/" => fn($a, $b) => $b != 0 ? $a / $b : "Tidak bisa dibagi 0"
        ];

        $hasil = isset($ops[$op]) ? $ops[$op]($num1, $num2) : "Operator tidak valid!";
        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
