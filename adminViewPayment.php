<?php
    session_start();

    if($_SESSION['adminUsername']){
        $greetings = "Welcome ".$_SESSION['adminUsername'];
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
    <title>Admin View Payment | page</title>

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

<h3>Payment History</h3>
<a href="admin.php" style="margin-left: 20px">View Users</a>
<br>
<br>

    <table>
        <thead>
            <tr>
                <td>Payment ID</td>
                <td>Order ID</td>
                <td>User ID</td>
                <td>Amount</td>
                <td>Paid By</td>
                <td>Transection Id</td>
                <td>Payment Medium</td>
                <td>Date</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM payment;";
                $data = mysqli_query($connection, $query);
                $result = mysqli_num_rows($data);

                if($result > 0){
                    while($row = mysqli_fetch_assoc($data)){
                        echo "
                        <tr>
                        <td>".$row['payment_id']."</td>
                        <td>".$row['order_id']."</td>
                        <td>".$row['user_id']."</td>
                        <td>".$row['amount']."</td>
                        <td>".$row['paid_by']."</td>
                        <td>".$row['transaction_id']."</td>
                        <td>".$row['payment_medium']."</td>
                        <td>".$row['date']."</td>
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
