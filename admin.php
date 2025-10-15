<?php
    session_start();
    include('connection.php');

    if(isset($_SESSION['adminUsername'])){
        $greetings = "Welcome " . $_SESSION['adminUsername'];
    }else{
        header("location: login.php");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | dashboard</title>

    <style>
        table, th, td{
            border: 1px solid black;
            border-collapse: collapse;
            padding: 10px;
        }
    </style>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <h2><?php echo $greetings ?></h2>

    <?php echo $_GET['msg']; ?>
    <h3>User List</h3>
    
    <a href="products.php" style="margin-left: 20px">View Products</a>
    <a href="adminViewCart.php" style="margin-left: 20px">View Cart</a>
    <a href="adminViewPayment.php" style="margin-left: 20px">View Payment History</a>
    <br>
    <br>
    <table>
        <thead>
            <tr>
                <td>Id</td>
                <td>Name</td>
                <td>Phone</td>
                <td>Email</td>
                <td>Address</td>
                <td>Create Date</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM users";
                $data = mysqli_query($connection, $query);
                $result = mysqli_num_rows($data);

                if($result > 0){
                    while($row = mysqli_fetch_assoc($data)){
                        echo "
                            <tr>
                                <td>".$row['user_id']."</td>
                                <td>".$row['name']."</td>
                                <td>".$row['phone']."</td>
                                <td>".$row['email']."</td>
                                <td>".$row['address']."</td>
                                <td>".$row['timeStamp']."</td>
                                <td>
                                    <a href='edit.php?id=".$row['user_id']."'>Edit</a>
                                    <a href='delete.php?id=".$row['user_id']."'>Delete</a>
                                </td>
                            </tr>
                        ";
                    }
                }
            ?>
        </tbody>
    </table>

    <br>
    <a href="logout.php">Log Out</a>
</body>
</html>
