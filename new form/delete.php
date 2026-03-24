<?php

    include "connection.php";

    if(isset($_GET['deleteid'])){

            $deleteid=$_GET['deleteid'];
            $sql="delete from employees where id=$deleteid";
            $result=mysqli_query($conn,$sql);

            if($result){
                header('location:display.php');
        
            }
    }


?>
