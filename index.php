<?php
include 'add.php';
include 'subtract.php';
include 'multiply.php';
include 'divide.php';

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = $_POST['num1'];
    $n2 = $_POST['num2'];
    $op = $_POST['operation'];

    if ($op == "add") $result = add($n1, $n2);
    if ($op == "sub") $result = subtract($n1, $n2);
    if ($op == "mul") $result = multiply($n1, $n2);
    if ($op == "div") $result = divide($n1, $n2);
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="calc-card">
        <form method="post">
            <input type="number" name="num1" required>
            <select name="operation">
                <option value="add">+</option>
                <option value="sub">-</option>
                <option value="mul">*</option>
                <option value="div">/</option>
            </select>
            <input type="number" name="num2" required>
            <button type="submit">Calculate</button>
        </form>
        <h3>Result: <?php echo $result; ?></h3>
    </div>
</body>
</html>
