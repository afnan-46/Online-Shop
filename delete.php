<?php
    session_start();
    if(isset($_SESSION['adminUsername'])){
        
    }else{
        header("location: login.php");
    }
    include('connection.php');
    
    if(isset($_GET['id'])){
        $user_id = $_GET['id'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DELETE USER | page</title>

    <style>
        table, th, td{
            border: 1px solid black;
            border-collapse: collapse;
            padding: 10px;
        }
        img{
            width: 70px;
            height: 70px;
        }
    </style>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h3>Are you sure, you want to delete this row??</h3>

    <table>
        <thead>
            <tr>
                <td>Id</td>
                <td>Name</td>
                <td>Phone</td>
                <td>Email</td>
                <td>Address</td>
                <td>Create Date</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM users WHERE user_id=$user_id;";
                $result = mysqli_query($connection, $query);
                if($result){
                    while($row = mysqli_fetch_assoc($result)){
                        echo "
                            <tr>
                                <td>".$row['user_id']."</td>
                                <td>".$row['name']."</td>
                                <td>".$row['phone']."</td>
                                <td>".$row['email']."</td>
                                <td>".$row['address']."</td>
                                <td>".$row['timeStamp']."</td>
                            </tr>
                        ";
                    }
                }
            ?>
        </tbody>
    </table>
    <br><br>
    <form action="" method="POST">
        <input type="submit" name="submit" value="Delete">
        <br><br>
        <a href="admin.php">Cancel</a>
    </form>

    <?php
        if($_POST['submit']){
            //$conn = new mysqli("localhost", "root", "", "onlineShop");

            $sql = "DELETE FROM users WHERE user_id=$user_id;";
            $result = mysqli_query($connection, $sql);

            if($result){
                header("location: admin.php?msg=1 user deleted successfully....!!");
            }else{
                echo"<br> Error: ". mysqli_error($connection);
            }
        }
    ?>
</body>
</html>
