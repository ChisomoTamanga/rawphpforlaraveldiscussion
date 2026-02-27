<?php
require_once "../components/databaseconnection.php"; //include every resource we are using

$sqls = "select * from `products`;";


$result = $connection->query($sqls);
while($datas = mysqli_fetch_array($result)){
    //if the button clicked has the id in question
    //id = $datas[0];
    //isset($_POST[name of the button])
    $id = $datas[0];
    if(isset($_POST[$id])){
        echo $id;
        $text = substr($_POST[$id], 0, 2); //delete01 12 //it is getting first 2 characters
        if($text != 'de'){//edit ed
            // passing id to the edit page
            session_start();
            $_SESSION['id'] = $id;
            $_SESSION['name'] = $datas[1];
            $_SESSION['price'] = $datas[2];
            header('location:../home/index.php');
            // product name (name)
            // price product price
            // update
        }else{//delete
            delete($id);
        }
    }

}

function delete($id){
    $connection = mysqli_connect('127.0.0.1','root', "", 'dbname');
    $deletes = "DELETE FROM `products` WHERE `products`.`id` = {$id};";
    if(!$connection->query($deletes)){
        echo "alert('delete failed!!')";
    }
    
    header("location:../home/index.php");
}

//functions
if(isset($_POST['submit'])){
    session_start();
        $productName = $_POST['pname'];
        $price = $_POST['price'];
    if(!isset($_SESSION['id'])){
            $sqls = "INSERT INTO `products` (`id`, `name`, `price`) VALUES (NULL, '$productName', '$price')";
            
    }else{
        $id = $_SESSION['id'];
        $sqls = "UPDATE `products` SET `name` = '$productName' , `price` = '$price' WHERE `products`.`id` = $id;";
        unset($_SESSION['id']);
    }
    if($connection->query($sqls)){
        header("location:../home/index.php");
    }
}
