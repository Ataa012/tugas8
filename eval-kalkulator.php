<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator EVAL</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Kalkulator (Eval)</h2>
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

        // Hindari security risk pada eval (sebaiknya hanya contoh belajar)
        $exp = "$num1 $op $num2";
        $hasil = eval("return $exp;");

        echo "<h3>Hasil: $hasil</h3>";
    }
    ?>
</body>
</html>
