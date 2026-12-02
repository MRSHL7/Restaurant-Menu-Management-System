<?php

session_start();

$conn = new mysqli("localhost","root","","db_php");

if(!$conn){
    echo "<script> alert('Connection Failed. Please Try Again.') </script>";
}

?>