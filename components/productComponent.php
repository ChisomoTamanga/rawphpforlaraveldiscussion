<?php
    session_start();
    if(isset($_SESSION['name'])){
            $id = $_SESSION['id'];
            $productName = $_SESSION['name'];
            $productPrice = $_SESSION['price'];
    }

    unset($_SESSION['name']);
?>

<form method="post" action="../controller/productscontroller.php">
    <input type="text" value="<?php if(isset($productName)){
                    echo $productName; 
        } 
    ?>" name="pname" placeholder="product name"/>
    <input type="number" value="<?php if(isset($productPrice)){
            echo $productPrice; 
        }?>" name="price" placeholder="Price"/>
    <input type="submit" name="submit"/>
</form>

<?php
