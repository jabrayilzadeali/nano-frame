<?php

session_start();
var_dump($_COOKIE);
?>


<?php if ($_SESSION['username']): ?>
    <h2><?= $_COOKIE['cookie'] ?></h2>
    <h1>Hello <?= $_SESSION['username'] ?></h1>
    <form action="logout.php" method="post">
        <input type="submit" value="logout">
    </form>
<?php else: ?>
    <h1>Hello Anonymous user</h1>
    <a href="/index.php">Go Back to homepage</a>
<?php endif; ?>