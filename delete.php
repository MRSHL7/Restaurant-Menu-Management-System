<?php

include "db.php";
if(isset($_GET["menu_id"])){
    $menu_id = $_GET["menu_id"];

    $sql = $conn->prepare("delete from menu where menu_id = ?");
    $sql->bind_param("i",$menu_id);
    
    if($sql->execute()){
        header("location:dashboard.php");
    }
}

?>