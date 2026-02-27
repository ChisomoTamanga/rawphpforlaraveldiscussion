<?php
    require_once "../components/databaseconnection.php";
    include_once "../components/productComponent.php";
    $productQuery = "Select * from products"; 
    $productList = $connection->query($productQuery);
?>

<table>
    <tr>
        <th>Product Name</th>
        <th>Product Price</th>
        <th>Action</th>
    </tr>
    <form method="post" action="../controller/productscontroller.php">
        <?php
            while($data = mysqli_fetch_array($productList)){
                
                echo "<tr><td>".$data[1]."</td>";
                echo "<td>".$data[2]."</td>
                    <td><button name='$data[0]' value='delete$data[0]'>Delete</button></td>
                    <td><button name='$data[0]' value='edit$data[0]'>edit</button></td>
                </tr>";
            }
        ?>
    </form>
</table>