
<?php include 'header.html'; ?>
<h1>Home Page</h1>
<p>Welcome to the website.</p>
<?php include 'footer.html'; ?>

<?php
include 'database.php';
$username = "Patrick";
$password = "rock3";
$hash = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO users (user, password) VALUES ('$username', '$hash')";
try {
    mysqli_query($conn, $sql);
    echo "User is now registered.";
} catch(mysqli_sql_exception) {
    echo "Could not register user (username may be taken).";
}
mysqli_close($conn);
?>









