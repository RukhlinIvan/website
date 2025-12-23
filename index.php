<form action="index.php" method="post">
    <label>Radius:</label><br>
    <input type="text" name="radius"><br>
    <input type="submit" value="Calculate">
</form>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radius = $_POST['radius'];
    $circumference = round(2 * pi() * $radius, 2);
    $area = round(pi() * pow($radius, 2), 2);
    $volume = round((4/3) * pi() * pow($radius, 3), 2);
    echo "Circumference: {$circumference} cm<br>";
    echo "Area: {$area} cm²<br>";
    echo "Volume: {$volume} cm³<br>";
}
?>

<?php
$grade = 'B';
switch ($grade) {
    case 'A':
        echo "You did great!";
        break;
    case 'B':
        echo "You did good!";
        break;
    case 'C':
        echo "You did okay.";
        break;
    case 'D':
        echo "You did poorly.";
        break;
    case 'F':
        echo "You failed.";
        break;
    default:
        echo "{$grade} is not a valid grade.";
}
?>


<?php
$temp = 25;
$isSunny = true;
if ($temp >= 0 && $temp <= 30 && $isSunny) {
    echo "The weather is good.";
} else {
    echo "The weather is bad.";
}
?>

<?php
for ($i = 0; $i < 5; $i++) {
    echo "Hello {$i}<br>";
}
?>

