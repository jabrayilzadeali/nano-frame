<?php
session_start();
require_once 'helpers.php';

if (isset($_POST['submit'])) {
    $username = htmlspecialchars($_POST['username'] ?? '');
    $password = htmlspecialchars($_POST['password'] ?? '');
    $confirmPassword = htmlspecialchars($_POST['confirm_password'] ?? '');
    $users = $_SESSION['users'];
    $exists = (bool) array_filter($users, fn($u) => $u['username'] === $username);
    if (!$exists && $password === $confirmPassword) {
        $users[] = [
            'username' => $username,
            'password' => $password,
        ];
        $_SESSION['users'] = $users;
    } 
    dd('create_account.php', $users);

    echo "$username,  $password, $confirmPassword";
}

?>

<form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
    <label for="name">Username: </label>
    <input type="text" name="username">

    <br>

    <label for="password">password: </label>
    <input type="password" name="password">

    <br>

    <label for="confirm_password">Confirm password: </label>
    <input type="password" name="confirm_password">

    <input type="submit" name="submit" value="submit">
    
</form>