<?php

    include "connection.php";

        $updateid=$_GET['updateid'];
        $sql="select *from employees where id=$updateid";

        $result=mysqli_query($conn,$sql);
        $row=mysqli_fetch_assoc($result);

        $id=$row['id'];
        $name=$row['name'];
        $gender=$row['gender'];
        $dob=$row['dob'];
        $address=$row['address'];

        if($_SERVER["REQUEST_METHOD"]=="POST"){
            $new_id=$_POST['id'];
            $new_name=$_POST['name'];
            $new_gender=$_POST['gender'];
            $new_dob=$_POST['dob'];
            $new_address=$_POST['address'];

            $sql="update employees set
            id='$new_id',
            name='$new_name',
            gender='$new_gender',
            dob='$new_dob',
            address='$new_address'
            where id='$updateid'";

            if(mysqli_query($conn,$sql)){
                header('location:display.php');
            }
        }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <h1>Update Registeration</h1>
        <div class="container">
            <form method="post">
                <label>ID: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                 <input type="text" placeholder="enter your id" name="id" value="<?php echo $id?>"><br>
                <label>Name:&nbsp;&nbsp;&nbsp;</label>
                 <input type="text" placeholder="enter your name" name="name" value="<?php echo $name?>"><br>
                <label>Gender:</label>
                <input type="radio" name="gender" value="male"<?php if($gender=='male') echo "checked";?>>Male
                <input type="radio"  name="gender" value="female"<?php if($gender=='female') echo "checked";?>>Female<br>
                <label>Date OF Birth:</label>
                <input type="date" name="dob" value="<?php echo $dob?>">
                <label>Address:</label><br>
                <textarea name="address"  cols="50" rows="7" ><?php echo $address?></textarea><br><br>
                <button class="Reset" value="Reset">Reset</button>
                <button class="Submit" value="Submit">Submit</button>
            </form>
        </div>
</body>
</html>