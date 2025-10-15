<?php
    session_start();
    include('connection.php');
    if(isset($_SESSION['adminUsername'])){
        
    }else{
        header("location: login.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h3>Add new product</h3>

    <form action="" method="POST">
        <input type="text" name="name" placeholder="Product Name" required>
        <br>
        <br>
        <input type="number" name="price" placeholder="Price" required>
        <br>
        <br>
        <input type="textfield" name="description" placeholder="Description" required>
        <br>
        <br>
        <input type="text" name="category" placeholder="Category" required>
        <br>
        <br>
        <input type="number" name="stock" placeholder="Stock" required>
        <br>
        <br>
        <input type="text" name="image" placeholder="Insert Image" required>
        <label for="image">please type the image path or url(example: "images/example.jpg")</label>
        <br><br>
        <input type="submit" name="submit" value="Add item">
        <br><br>
        <a href="products.php">Cancel</a>
    </form>

    <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $category = $_POST['category'];
            $stock = $_POST['stock'];
            $imagePath = $_POST['image'];
            $image = "$imagePath";

            $query = "SELECT * FROM products WHERE name='$name' AND price='$price';";
            $data = mysqli_query($connection, $query);
            $result = mysqli_num_rows($data);

            if($result == 1){
                echo"<br> Account already exist!! please login.";
            }else{
                $query = "INSERT INTO products (product_id, image, name, price, description, category, stock)
                VALUE(NULL, '$image', '$name', '$price', '$description', '$category','$stock');";

                $result = mysqli_query($connection, $query);

                if(!$result){
                    echo"Error: ".$connection->error;
                }else{
                    header('location: products.php?msg=item added successfully...!!');
                }
            }
        }
    ?>
</body>
</html>
