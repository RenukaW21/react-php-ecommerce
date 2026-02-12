<?php

$conn = mysqli_connect("localhost", "root", "", "backend_db");



if(!$conn){
    die("Connection Failed");
}else{
    // echo("Connection Ok");
}

?>