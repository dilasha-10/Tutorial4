if ($op == "multiply") {
$result = $num1 * $num2;
}

2nd batch:

<?php
function divide($num1, $num2) {
if ($num2 == 0) {
return "Error: Division by zero";
}
return $num1 / $num2;
}
?>