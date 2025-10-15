<?php
    include('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User | Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h3>Add new user</h3>

    <form action="" method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <br>
        <br>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <br>
        <br>
        <input type="email" name="email" placeholder="Email" required>
        <br>
        <br>
        <input type="text" name="address" placeholder="Address" required>
        <br>
        <br>
        <input type="text" name="username" placeholder="Username" required>
        <br>
        <br>
        <input type="password" name="password" placeholder="Password" required>
        <br>
        <br>
        <input type="submit" name="submit" value="Sign Up">
        <br><br>
        <a href="login.php">Cancel</a>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $address = $_POST['address'];
            $usr = $_POST['username'];
            $pwd = $_POST['password'];

            $query = "SELECT * FROM users WHERE phone='$phone' OR email='$email' OR username='$usr';";
            $data = mysqli_query($connection, $query);
            $result = mysqli_num_rows($data);

            if($result == 1){
                echo"<br> Account already exist!! please login.";
            }else{
                $query = "INSERT INTO users (user_id, name, phone, email, address, timeStamp, username, password)
                VALUE(NULL, '$name', '$phone', '$email', '$address', CURRENT_TIMESTAMP(), '$usr', '$pwd');";

                $result = mysqli_query($connection, $query);

                if(!$result){
                    echo"Error: ".$connection->error;
                }else{
                    header('location: login.php?msg=registration successfull...!!');
                }
            }
        }
    ?>
</body>
</html>
