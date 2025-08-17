<?php
$hostName ="localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "gardenia";

$conn= mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
if(!$conn){
    die("SOmething went wrong");

}
?>