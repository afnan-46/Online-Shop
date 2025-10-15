<?php
    session_start();
    if(isset($_SESSION['adminUsername'])){
        
    }else{
        header("location: login.php");
    }
    include('connection.php');

    if($_GET['id']){
        $id = $_GET['id'];

        $query = "SELECT * FROM users WHERE user_id='$id';";
        $result = mysqli_query($connection, $query);

        if(!$result){
            echo "Error: " . $conncention->error;
        }else{
            $data = mysqli_fetch_assoc($result);

            $name = $data['name'];
            $phone = $data['phone'];
            $email = $data['email'];
            $address = $data['address'];
        }

    }else{
        header("loaction: admin.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User | Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h3>Edit user</h3>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $name; ?>" placeholder="Full Name" required>
        <br>
        <br>
        <input type="text" name="phone" value="<?php echo $phone; ?>" placeholder="Phone Number" required>
        <br>
        <br>
        <input type="email" name="email" value="<?php echo $email; ?>" placeholder="Email" required>
        <br>
        <br>
        <input type="text" name="address" value="<?php echo $address; ?>" placeholder="Address" required>
        <br>
        <br>
        <input type="submit" name="submit" value="Update"><br><br>
        <a href="admin.php">Cancel</a>
    </form>
    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){

            $conn = new mysqli("localhost", "root", "", "onlineShop");

            $uName = $_POST['name'];
            $uPhone = $_POST['phone'];
            $uEmail = $_POST['email'];
            $uAddress = $_POST['address'];

            $sql = "UPDATE users SET name='$uName', phone='$uPhone', email='$uEmail', address='$uAddress' WHERE user_id=$id;";
            
            $result = $conn->query($sql);

            
            if($result){
                header("location: admin.php?msg=user info updated successfull...!!");
                
            }else{
                echo"<br> Error: ". mysqli_error($connection);
            }
        }
    ?>


</body>
</html>
