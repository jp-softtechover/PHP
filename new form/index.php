<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>new registration form</title>
</head>
<body>
        <h1>Registeration Form</h1>
        <div class="container">
            <form action="index.php" method="post">
                <label>ID: &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                 <input type="text" placeholder="enter your id" name="id" required><br>
                <label>Name:&nbsp;&nbsp;&nbsp;</label>
                 <input type="text" placeholder="enter your name" name="name" required><br>
                <label>Gender:</label>
                <input type="radio" value="male" name="gender" >Male
                <input type="radio" value="female" name="gender" >Female<br>
                <label>Date OF Birth:</label>
                <input type="date" name="dob" required>
                <label>Address:</label><br>
                <textarea name="address"  cols="50" rows="7" placeholder="enter your address" required></textarea><br><br>
                <button class="Reset" value="Reset">Reset</button>
                <button class="Submit" value="Submit">Submit</button>
            </form>
        </div>
        <?php
            include "connection.php";

             if ($_SERVER["REQUEST_METHOD"] == "POST"){
                $id=$_POST["id"];
                $name=$_POST["name"];
                $gender=$_POST["gender"];
                $dob=$_POST["dob"];
                $address=$_POST["address"];
                $sql="insert into employees (id,name,gender,dob,address) values('$id','$name','$gender','$dob','$address')";
                $result=mysqli_query($conn, $sql);
                     if($result){
                             //echo "<br><b><h2>data submitted successfully!!</b></h2>";
                             header('location:display.php');
                    }
                }
           
        ?>

</body>
</html>