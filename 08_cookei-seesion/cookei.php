<?php
$username = "admin";
$password = "password";

setcookie("username" ,$username, time()+10);
setcookie("password", $password, time()+10);

echo "<h1>Set cookei </h1>";

?>