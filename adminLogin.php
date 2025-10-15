<?php
    session_start();
    include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<h3>Admin Login</h3>

<form action="" method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <input type="submit" name="submit" value="Login">
    <br><br>
    <a href="login.php"><--back</a>
</form>

<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $usr = $_POST['username'];
        $pass = $_POST['password'];

        $query = "SELECT * FROM admin WHERE username='$usr' AND password='$pass'";
        $data = mysqli_query($connection, $query);
        $result = mysqli_num_rows($data);

        if($result == 1){
            $_SESSION['adminUsername'] = $usr;
            header("location: admin.php");
        }else{
            echo"Invalid username or password.";
        }
    }
?>





</body>
</html>
