<?php
    session_start();

    if(isset($_SESSION['adminUsername'])){
        $greetings = "Welcome " . $_SESSION['adminUsername'];
    }else{
        header("location: login.php");
    }
    include('connection.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin View Cart | page</title>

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

<h3>Cart</h3>
<a href="admin.php" style="margin-left: 20px">View Users</a>
<br>
<br>
    <table>
        <thead>
            <tr>
                <td>Cart ID</td>
                <td>Order ID</td>
                <td>User ID</td>
                <td>Product ID</td>
                <td>Product name</td>
                <td>Price</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM cart;";
                $data = mysqli_query($connection, $query);
                $result = mysqli_num_rows($data);

                if($result > 0){
                    while($row = mysqli_fetch_assoc($data)){
                        echo "
                        <tr>
                        <td>".$row['cart_id']."</td>
                        <td>".$row['order_id']."</td>
                        <td>".$row['user_id']."</td>
                        <td>".$row['product_id']."</td>
                        <td>".$row['product_name']."</td>
                        <td>$".$row['price']."</td>
                        </tr>
                        ";
                    }
                }else{

                }
            ?>
        </tbody>
    </table>
</body>
</html>
