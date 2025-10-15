<?php
    session_start();
    if(isset($_SESSION['adminUsername'])){
        
    }else{
        header("location: login.php");
    }
    include('connection.php');
    $product_id = "";
    if(isset($_GET['id'])){
        $product_id = $_GET['id'];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DELETE PRODUCT | page</title>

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
                <td>Image</td>
                <td>Name</td>
                <td>Price</td>
                <td>Description</td>
                <td>Category</td>
                <td>Stock</td>
            </tr>
        </thead>
        <tbody>
            <?php
                $query = "SELECT * FROM products WHERE product_id='$product_id';";
                $result = mysqli_query($connection, $query);

                if($result){
                    while($row = mysqli_fetch_assoc($result)){
                        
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
        <a href="products.php">Cancel</a>
    </form>

    <?php
        if($_POST['submit']){
            //$conn = new mysqli("localhost", "root", "", "onlineShop");

            $sql = "DELETE FROM products WHERE product_id=$product_id;";
            $result = mysqli_query($connection, $sql);

            if($result){
                header("location: products.php?msg=item deleted successfully....!!");
            }else{
                echo"<br> Error: ". mysqli_error($connection);
            }
        }
    ?>
</body>
</html>
