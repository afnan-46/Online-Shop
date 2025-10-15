<?php
    session_start();
    if(isset($_SESSION['name']) && isset($_SESSION['user_id'])){
        $greetings = "Welcome " . $_SESSION['name'];
        $user_id = $_SESSION['user_id'];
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
    <title>Welcome | page</title>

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
    <?php
        echo $greetings;
    ?>

    <h3>Product List</h3>
    <br>
    
    <form action="" method="POST">
        <label>Category:</label>
        <select name="category">
            <option value="" >All</option>
            <option value="beauty" >Beauty</option>
            <option value="fashion" >Fashion</option>
            <option value="electronic" >Electronic</option>
        </select>
        <input type="text" name="searchValue" placeholder="Search">
        <input type="submit" name="submit" value="Search">
    </form>
    <br>
    <span><a href="viewCart.php?id=<?php echo $user_id; ?>">Cart</a></span>
    <span><a style="margin-left: 20px" href="pHistory.php?id=<?php echo $user_id; ?>">Payment history</a></span>
    <?php
        if($_POST['submit']){
            $category = $_POST['category'];
            $searchValue = $_POST['searchValue'];
            
            $searchResult = "";
            if(($category == "") && isset($searchValue)){
                $query = "SELECT * FROM products WHERE name='$searchValue';";
                $searchResult = $searchValue;
            }
            elseif(($category != "")){
                $query = "SELECT * FROM products WHERE category='$category';";
                $searchResult = $category;
                if($searchValue){
                    $query = "SELECT * FROM products WHERE category='$category' AND name='$searchValue';";
                    $searchResult = $searchValue." from ".$category;
                }

            }
            
            $data = mysqli_query($connection, $query);
            $result = mysqli_num_rows($data);

            unset($searchValue);
            if($result > 0){
                echo"
                <br>
                <h4>Search result: ".$searchResult."</h4>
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
                    <tbody> "?>
                        <?php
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
                                        <td>
                                            <a href='cart.php?product_id=".$row['product_id']."'>add to cart</a>
                                        </td>
                                    </tr>
                                ";
                            }
                        ?>
                    </tbody>
                </table><?php 

                ;
            }
        }
    ?>
    <br>
    <h4>All products: </h4>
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
                $query = "SELECT * FROM products;";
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
                                <td>
                                    <a href='cart.php?product_id=".$row['product_id']."'>add to cart</a>
                                </td>
                            </tr>
                        ";
                    }
                }
            ?>
        </tbody>
    </table>





    <br><br><a href="logout.php">LogOut</a>
</body>
</html>
