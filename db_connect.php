<?php

// default assign connect to the server
$servernane = "localhost";
$username = "root";
$password = "";
$database = "school";

$conn = mysqli_connect($servernane,$username,$password,$database);

//check database connection

        if(!$conn){

            die("connection failed :". mysqli_connect_error());
        }
        
         



?>