<?php

    $conn=mysqli_connect("localhost","root","","student_db");

    if($conn->connect_error){
        die("connection failed");
    }
    echo"DATABSE connected successfully";

    
?>