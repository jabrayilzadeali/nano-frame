<?php

// var_dump($GLOBALS);
// var_dump($_SERVER);
// var_dump($_GET);
// var_dump($_POST);
// var_dump($_FILES);
// var_dump($_COOKIE);
// var_dump($_SESSION);
// var_dump($_REQUEST);
// var_dump($_ENV);

// echo 'hello ' . ($_COOKIE['name'] ?? 'stranger') . '<br>';
session_start();
require_once 'helpers.php';


if (empty($_SESSION['users'])) {
    $_SESSION['users'] = [
        [
            'username' => 'john',
            'password' => '1234'
        ],
        [
            'username' => 'test',
            'password' => '1234'
        ],
    ];
}

$users = $_SESSION['users'];

// dd($users);

if (isset($_POST['submit'])) {
    setcookie('cookie', 'coolCookie');
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);
    $users = $_SESSION['users'];
    // $user = array_filter($users, fn($u) => $u['username'] === $username)[0] ?? null;
    $user = current(array_filter($users, fn($u) => $u['username'] === $username)) ?: null;
    // $user = !empty($exists) ? $exists[0] : null;

    // dd($users, $user);
    if (!empty($user) && $password == $user['password']) {
        $_SESSION['username'] = $user['username'];
        header('Location: /second_page.php');
    } else {
        echo 'Incorrect login info';
    }
}

?>

<form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
    <label for="name">Username: </label>
    <input type="text" name="username">

    <br>

    <label for="age">password: </label>
    <input type="password" name="password">

    <br>

    <input type="submit" name="submit" value="submit">
    <a href="create_accoutn.php">create account</a>

</form>