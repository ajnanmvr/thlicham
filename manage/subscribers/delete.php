<?php

require_once('init.php');

if(isset($_POST['delete'])){
    $id = $_POST['id'];

    $type = $_POST['type'];
    $url = "";

    if($type == 'print'){
        $url = "subscribers.php";
    }else{
        $url = "subscribersDgt.php";
    }

    if($db->query("DELETE FROM subscribers WHERE id = {$id}")){
        redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url."?deleted");
    }else{
        redirect("http://".$_SERVER['HTTP_HOST']."/manage/subscribers/edit.php?id={$id}");
    }
}

?>