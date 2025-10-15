<?php
    session_start();
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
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
    <title>Document</title>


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
    <h2>Payment History</h2>
    <table>
    <thead>
    <tr>
    <td>Payment Id</td>
    <td>Order Id</td>
    <td>Amount</td>
    <td>Transection Id</td>
    <td>Payment Getway</td>
    <td>Date</td>
    </tr>
    </thead>
    <tbody>
    <?php
        $query = "SELECT * FROM payment WHERE user_id='$user_id';";
        $data = mysqli_query($connection, $query);
        $result = mysqli_num_rows($data);

        if($result > 0){
            while($row = mysqli_fetch_assoc($data)){
                $payment_id = $row['payment_id'];
                $order_id = $row['order_id'];
                $amount = $row['amount'];
                $transaction_id = $row['transaction_id'];
                $medium = $row['payment_medium'];
                $date = $row['date'];
    
                echo "
                <tr>
                <td>".$payment_id."</td>
                <td>".$order_id."</td>
                <td>".$amount."</td>
                <td>".$transaction_id."</td>
                <td>".$medium."</td>
                <td>".$date."</td>
                </tr>
                ";
            }
        }
    ?>
    </tbody>
    </table>
    <br><br>
    <a href="index.php">Back</a>
</body>
</html>
