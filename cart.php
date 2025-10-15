<?php
    session_start();
    include("connection.php");

    // 1. Ensure the user is logged in.
    if(!isset($_SESSION['user_id'])){
        header("location: login.php");
        exit(); // Stop the script after redirecting.
    }

    // 2. Ensure a product_id was provided in the URL.
    if(!isset($_GET['product_id'])){
        header("location: index.php"); // Redirect if no product is selected
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $product_id = $_GET['product_id'];
    $order_id = null;

    // 3. Check if an active order already exists in the session.
    if(isset($_SESSION['order_id'])){
        $order_id = $_SESSION['order_id'];
    } else {
        // 4. If no order exists in the session, CREATE A NEW ONE in the 'orders' table.
        $query_create_order = "INSERT INTO orders (user_id, status) VALUES ('$user_id', 'pending')";
        
        // Execute the query to create the order
        if(mysqli_query($connection, $query_create_order)){
            // Get the new order_id that the database just generated via AUTO_INCREMENT
            $order_id = mysqli_insert_id($connection);
            
            // If we got a valid new ID, save it to the session.
            if ($order_id > 0) {
                 $_SESSION['order_id'] = $order_id;
            } else {
                // This is a critical failure. The new order was not created correctly.
                die("Error: Could not retrieve new order ID after creation.");
            }
        } else {
            // If the query to create the order fails, stop everything.
            die("Fatal Database Error: Could not create a new order record. Please check your 'orders' table. Error: " . mysqli_error($connection));
        }
    }

    // 5. By this point, we MUST have a valid $order_id. Now, get product details.
    $query_product_details = "SELECT name, price FROM products WHERE product_id='$product_id'";
    $result_product = mysqli_query($connection, $query_product_details);

    if(mysqli_num_rows($result_product) > 0){
        $row = mysqli_fetch_assoc($result_product);

        // 6. Finally, insert the product into the 'cart' table using the valid order_id.
        $query_insert_cart = "INSERT INTO cart (order_id, user_id, product_id, product_name, price) VALUES ('$order_id', '$user_id', '$product_id', '{$row['name']}', '{$row['price']}')";
        
        if(mysqli_query($connection, $query_insert_cart)){
            header("location: index.php?msg=Product added to cart successfully.");
            exit();
        } else {
            // This is where your original error was thrown.
            echo "Error: Product could not be added to cart. " . mysqli_error($connection);
        }
    } else {
        echo "Error: Product not found.";
    }
?>