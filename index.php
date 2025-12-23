<form action="index.php" method="post">
    <label>Enter a number to count up to:</label><br>
    <input type="text" name="counter"><br>
    <input type="submit" value="Start">
</form>

<?php
$seconds = 0;
$running = true;
while ($running) {
    $seconds++;
    echo "Seconds: {$seconds}<br>";
    if ($seconds >= 10) { // Условный выход из цикла
        $running = false;
    }
}
?>


