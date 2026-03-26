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

echo 'hello ' . ($_COOKIE['name'] ?? 'stranger') . '<br>';

if (isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $age = htmlspecialchars($_POST['age']);
    setcookie('name', $name);
    setcookie('age', $age);
    // $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    // var_dump($name);
    echo $name . ' | '; 
    echo $age;
    var_dump($GLOBALS);
    var_dump($_COOKIE);
    // echo $_GET['name'];
}

?>

<form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
    <label for="name">Name: </label>
    <input type="text" name="name">

    <br>

    <label for="age">Age: </label>
    <input type="text" name="age">

    <br>

    <input type="submit" name="submit" value="submit">

</form>