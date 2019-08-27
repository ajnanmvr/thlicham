<?php

require_once('init.php');

if(isset($_POST['delete'])){
    $id = $_POST['id'];

    
    if($db->query("DELETE FROM pincodes WHERE id = {$id}")){
        redirect("http://".$_SERVER['HTTP_HOST']."/manage/pincodes.php?deleted");
    }else{
        redirect("http://".$_SERVER['HTTP_HOST']."/manage/pincodes/edit.php?id={$id}");
    }
}

?>