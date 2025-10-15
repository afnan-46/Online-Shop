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
        img{
            width: 70px;
            height: 70px;
        }
    </style>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <h2><?php echo $greetings ?></h2>
    <h3>Product List</h3>
    <a href="addProduct.php">Add New Product</a>
    <a href="admin.php" style="margin-left: 20px">View Users</a>
    <br>
    <br>
    <table>
        <thead>
            <tr>
                <td>Id</td>
                <td>Image</td>
                <td>Name</td>
                <td>Price</td>
                <td>Description</td>
                <td>Category</td>
                <td>Stock</td>
                <td>Action</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM products";
                $data = mysqli_query($connection, $query);
                $result = mysqli_num_rows($data);

                if($result > 0){
                    while($row = mysqli_fetch_assoc($data)){
                        
                        $image = $row['image'];
                        $imgScript = "<img src=".$image."/>";
                        echo "
                            <tr>
                                <td>".$row['product_id']."</td>
                                <td>".$imgScript."</td>
                                <td>".$row['name']."</td>
                                <td>$".$row['price']."</td>
                                <td>".$row['description']."</td>
                                <td>".$row['category']."</td>
                                <td>".$row['stock']."</td>
                                <td>
                                <a href='editProduct.php?id=".$row['product_id']."'>Edit</a>
                                <a href='deleteProduct.php?id=".$row['product_id']."'>Delete</a>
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
