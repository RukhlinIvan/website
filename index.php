
<?php include 'header.html'; ?>
<h1>Home Page</h1>
<p>Welcome to the website.</p>
<?php include 'footer.html'; ?>

<?php
// Установка cookie на 1 день
setcookie("favorite_food", "pizza", time() + 86400, "/");
// Чтение cookie
if (isset($_COOKIE['favorite_food'])) {
    echo "Buy some {$_COOKIE['favorite_food']}!";
}
// Удаление cookie (установка времени в прошлом)
setcookie("favorite_food", "", time() - 3600, "/");
?>

<?php
session_start();
// Установка данных сессии
$_SESSION['username'] = "SpongeBob";
// Чтение данных сессии
echo "Welcome {$_SESSION['username']}";
// Уничтожение сессии (выход)
session_destroy();
?>

<?php
// Динамическое указание файла в action формы
$current_file = htmlspecialchars($_SERVER['PHP_SELF']);
echo "<form action='{$current_file}' method='post'>";
// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "Form submitted via POST.";
}
?>

<?php
$password = "pizza123";
// Создание хеша
$hash = password_hash($password, PASSWORD_DEFAULT);
// Проверка пароля
if (password_verify($password, $hash)) {
    echo "Password is correct!";
} else {
    echo "Incorrect password.";
}

?>








