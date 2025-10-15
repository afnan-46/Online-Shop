<?php
    session_start();
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
        $order_id = $_SESSION['order_id'];
    }else{
        header("location: login.php");
    }
    
    include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart | page</title>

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
    <h2>Cart</h2>

    <table>
        <thead>
            <tr>
                <td>Id</td>
                <td>Image</td>
                <td>Name</td>
                <td>Price</td>
                <td>Description</td>
                <td>Category</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT product_id FROM cart WHERE order_id=$order_id;";
                $data1 = mysqli_query($connection, $query);
                $result1 = mysqli_num_rows($data1);
                $totalAmount = 0;

                if($result1 > 0){
                    while($row1 = mysqli_fetch_assoc($data1)){
                        $product_id = $row1['product_id'];
    
                        $sql = "SELECT * FROM products WHERE product_id='$product_id';";
                        $data2 = mysqli_query($connection, $sql);
                        $result2 = mysqli_num_rows($data2);
    
                       
                        if($result2 > 0){
                            while($row2 = mysqli_fetch_assoc($data2)){
                                $totalAmount = $totalAmount + $row2['price'];
                                $image = $row2['image'];
                                $imgScript = "<img src=".$image."/>";
                                echo "
                                    <tr>
                                        <td>".$row2['product_id']."</td>
                                        <td>".$imgScript."</td>
                                        <td>".$row2['name']."</td>
                                        <td>$".$row2['price']."</td>
                                        <td>".$row2['description']."</td>
                                        <td>".$row2['category']."</td>
                                        <td>
                                            <a href='removeCart.php?product_id=".$row2['product_id']."'>remove</a>
                                        </td>
                                    </tr>
                                ";
                            }
                        }
                    }
                }
            ?>
        </tbody>
    </table>

    <h3>Total amount: <?php echo "$".$totalAmount; ?></h3>

    <a href="payment.php">Cheak out</a>
    <br><br>
    <a href="index.php">Back to home</a>

</body>
</html>
