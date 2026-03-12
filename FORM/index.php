<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>REGISTRATION FORM</h1>
    <form action="index.php" method="post">
        NAME: <input type="text" name="fname"><br><br>
        E-MAIL: <input type="text" name="email"><br><br>
        MOBILE:<input type="text" name="mobile"><br><br>
        GENDER: <input type="radio" name="gender" value="MALE">MALE
                <input type="radio" name="gender" value="FEMALE">FEMALE<br><br>
        ADDRESS:<textarea rows="5" cols="20" name="address"></textarea>
        <br><br>
        <input type="submit" value="Submit" class="btn">
    </form>
    <?php
    include "connect.php";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                echo "<h1><b>YOU ENTERED VALUES:</b></h1><br>";

                $name= $_POST["fname"];

                
                
                if(empty($name)){
                    echo "name is required<br>";
                }
                elseif(!preg_match("/^[a-zA-Z ]*$/",$name)){
                    echo "only letters and spaces allowed<br>";
                }
                else{
                    echo "NAME: $name<br>";
                }

                $email= $_POST["email"];

                if(empty($email)){
                    echo "email is requires<br>";
                }
                elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                    echo "enter valid email<br>";
                }
                else{
                    echo"EMAIL: $email<br>";
                }

                $mobile= $_POST["mobile"];

                if(empty($mobile)){
                    echo"mobile number is required<br>";
                }
                elseif(!preg_match("/^[0-9]{10}$/",$mobile)){
                    echo"enter 10-digits only and not use letters<br>";
                }
                else{
                    echo "MOBILE NO.: $mobile<br>";
                }
                
                $gender= $_POST["gender"];
                if(empty($gender)){
                    echo"gender is required<br>";
                }
                else{
                    echo "GENDER : $gender<br>";
                }

                $address = $_POST["address"];
                if(empty($address)){
                    echo "address is required<br>";
                }
                else{
                    echo "ADDRESS: $address<br>";
                }
        $sql= "INSERT INTO students(fname,email,mobile,gender,address) VALUES('$name','$email','$mobile','$gender','$address')";

        if(mysqli_query($conn, $sql)){
            echo "<br><br><br><b><h2>data inserted successfully!!</b></h2>";
        }
    } 
    
            
?>
</body>
</html>