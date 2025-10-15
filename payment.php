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
    <title>Payment | page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
        $query = "SELECT name FROM users WHERE user_id='$user_id';";

        $data = mysqli_query($connection, $query);
        $result = mysqli_num_rows($data);
        if($result > 0){
            while($row = mysqli_fetch_assoc($data)){
                $name = $row['name'];
            }
        }
        $totalAmount = 0;
        $sql = "SELECT price FROM cart WHERE order_id='$order_id';";
        $data = mysqli_query($connection, $sql);
        $result = mysqli_num_rows($data);
        if($result > 0){
            while($row = mysqli_fetch_assoc($data)){
                $totalAmount += $row['price'];
            }
        }
        
    ?>

    <h3>Name: <?php echo " ".$name; ?></h3>
    <h3>Total payable Amount: <?php echo " ".$totalAmount; ?></h3>

    <form action="" method='POST'>
        <select name="medium" >
            <option value="" >Select Payment Medium</option>
            <option value="visa card">Visa Card</option>
            <option value="master card">Master Card</option>
            <option value="bkash">Bkash</option>
            <option value="nagad">Nagad</option>
            <option value="rocket">Rocket</option>
        </select>

        <input type="submit" name="submit" value="Pay">
    </form>

    <?php
        if($_POST['submit']){
            $medium = $_POST['medium'];
            $transaction_id = "OSPZ".rand(100000, 999999) + $order_id;
            if($medium != ""){
                $query = "INSERT INTO payment (payment_id, order_id, user_id, amount, paid_by, transaction_id, payment_medium , date) VALUE (NULL, '$order_id', '$user_id', '$totalAmount', '$name', '$transaction_id', '$medium', current_timestamp());";
                $result = mysqli_query($connection, $query);
                
                if($result){
                    unset($_SESSION['order_id']);
                    $_SESSION['order_id'] = ($order_id + $order_id);
                    header("location: index.php?msg=Payment successful.");
                }else{
                    echo "Payment failed.". mysqli_error($connection);
                }
            }else{
                echo "<br>Please select a payment medium.";
            }
        }
    ?>
</body>
</html>
