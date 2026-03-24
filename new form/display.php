<?php

    include "connection.php";

    $sql="select *from employees";
    $result=mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin</title>
</head>
<body>
            <button class="adduser"><a href="index.php">Add User</a></button>
            <table class="tbl">
                <th>ID</th>
                <th>NAME</th>
                <th>GENDER</th>
                <th>DATE OF BIRTH</th>
                <th>ADDRESS</th>
                <th>UPDATE/DELETE</th>
                            <?php
                                if($result){
                                    while($row=mysqli_fetch_assoc($result)){
                                        $id=$row['id'];
                                        $name=$row['name'];
                                        $gender=$row['gender'];
                                        $dob=$row['dob'];
                                        $address=$row['address'];

                                        echo  '<tr class="data">
                                        <td>'.$id.'</td>
                                        <td>'.$name.'</td>
                                        <td>'.$gender.'</td>
                                        <td>'.$dob.'</td>
                                        <td>'.$address.'</td>
                                        <td>
                                        <button class="btn"><a href="update.php? updateid='.$id.'">Update</a></button>
                                        <button class="btndlt"><a href="delete.php? deleteid='.$id.'">Delete</a></button>
                                        </tr>';
                                    }
                                }
                            ?>
            </table>
</body>
</html>

