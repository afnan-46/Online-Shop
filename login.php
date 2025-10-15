<?php
    session_start();
    include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
<h3>User Login</h3>

<?php
    if($_SERVER['REQUEST_METHOD'] == 'GET'){
    //    echo $_GET['msg'];
    }
?>

<form action="" method="POST">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <input type="submit" name="submit" value="Login">
</form>

<?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $usr = $_POST['username'];
        $pass = $_POST['password'];

        $query = "SELECT * FROM users WHERE username='$usr' AND password='$pass'";
        $data = mysqli_query($connection, $query);
        $result = mysqli_num_rows($data);
        
        $row = mysqli_fetch_assoc($data);

        if($result == 1){
            $_SESSION['name'] = $row['name'];
            $_SESSION['user_id'] = $row['user_id'];
            header("location: index.php");
        }else{
            echo"Invalid username or password.";
        }
    }
?>
<br><br>
<a href="addUser.php">Sign Up!</a>
<br><br>
<a href="adminLogin.php">Admin Login?</a>


</body>
</html>
