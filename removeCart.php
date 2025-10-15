<?php
    session_start();
    if(isset($_SESSION['user_id'])){
        $user_id = $_SESSION['user_id'];
        $order_id = $_SESSION['order_id'];
    }else{
        header("location: login.php");
    }

    include("connection.php");

    if($_GET['product_id']){
        $product_id = $_GET['product_id'];

        $query = "DELETE FROM cart WHERE product_id='$product_id';";
        $result = mysqli_query($connection, $query);

        if($result){
            header("location: viewCart.php?msg=Product removed from cart successfully.");
            
        }else{
            echo "Error: Product not removed from cart.";
        }
    }
?>