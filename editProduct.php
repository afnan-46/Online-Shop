<?php
    session_start();
    if(isset($_SESSION['adminUsername'])){
        
    }else{
        header("location: login.php");
    }
    
    include('connection.php');

    if(isset($_GET['id'])){
        $product_id = $_GET['id'];

        $query = "SELECT * FROM products WHERE product_id='$product_id';";
        $result = mysqli_query($connection, $query);
        
        while($rows = mysqli_fetch_assoc($result)){
            $name = $rows['name'];
            $price = $rows['price'];
            $description = $rows['description'];
            $category = $rows['category'];
            $stock = $rows['stock'];
            $image = $rows['image'];

        }

    }else{
        header("loaction: admin.php");
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Page</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h3>Edit product</h3>

    <form action="" method="POST">
        <input type="text" name="name" value="<?php echo $name; ?>" placeholder="Product Name" required>
        <br>
        <br>
        <input type="number" name="price" value="<?php echo $price; ?>" placeholder="Price" required>
        <br>
        <br>
        <input type="text" name="description" value="<?php echo $description; ?>" placeholder="Description" required>
        <br>
        <br>
        <input type="text" name="category" value="<?php echo $category; ?>" placeholder="Category" required>
        <br>
        <br>
        <input type="number" name="stock" value="<?php echo $stock; ?>" placeholder="Stock" required>
        <br>
        <br>
        <input type="text" name="image" value='<?php echo $image; ?>' placeholder="Insert Image" required>
        <label for="image">please type the image path or url(example: "images/example.jpg")</label>
        <br><br>
        <input type="submit" name="submit" value="Update">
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

            $query = "UPDATE products SET name='$name', price='$price', description='$description', category='$category', stock='$stock', image='$image' WHERE product_id='$product_id';";
            $result = mysqli_query($connection, $query);

            if($result){
                header('location: products.php?msg=item added successfully...!!');
                
            }else{
                echo"<br> Error: ". mysqli_error($conncetion);
            }
        }
    ?>
</body>
</html>
