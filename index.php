<form action="index.php" method="post">
    <label>Enter a country:</label><br>
    <input type="text" name="country"><br>
    <input type="submit" value="Submit">
</form>

<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    if (empty($username)) {
        echo "Username is missing.";
    } else {
        echo "Hello {$username}";
    }
}
?>







