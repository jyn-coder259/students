<?php
$host = "localhost";
$name = "root";
$pass = "";
$dbname = "studentsdb";

//establich connection

$conn = mysqli_connect($host , $name , $pass , $dbname );

//conditional statement

if(!$conn){
    die("echo connection failed: " .mysqli_connect_error());
}
else{
    echo "";
}