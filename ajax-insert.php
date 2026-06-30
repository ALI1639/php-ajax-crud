<?php
$conn = mysqli_connect("localhost", "root", "", "test");

$first_name = $_POST["first_name"];
$last_name = $_POST["last_name"];

$sql = "INSERT INTO student1(first_name, last_name) VALUES ('{$first_name}', '{$last_name}')";

if(mysqli_query($conn, $sql)){
    echo 1;
}else{
    echo 0;
}
?>