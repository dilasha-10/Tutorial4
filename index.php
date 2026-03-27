<?php
// index.php - Initial Base Code
$result = "Waiting for input...";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $num1 = isset($_POST['num1']) ? (float)$_POST['num1'] : 0;
    $num2 = isset($_POST['num2']) ? (float)$_POST['num2'] : 0;
    $op = $_POST['operation'];

    // --- LOGIC SECTION START ---
    // Developers 1-4 will insert their code here

    // --- LOGIC SECTION END ---
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Team 5 Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="calculator-card">
        <h1>Group Calculator</h1>
        <form method="post">
            <input type="number" name="num1" step="any" placeholder="First Number" required>
            <select name="operation">
                <option value="add">Add (+)</option>
                <option value="subtract">Subtract (-)</option>
                <option value="multiply">Multiply (*)</option>
                <option value="divide">Divide (/)</option>
            </select>
            <input type="number" name="num2" step="any" placeholder="Second Number" required>
            <button type="submit">Calculate</button>
        </form>
        <div class="result-display">
            <strong>Result:</strong> <?php echo $result; ?>
        </div>
    </div>
</body>
</html>
