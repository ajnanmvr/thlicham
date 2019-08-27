<?php
// date_default_timezone_set('Asia/Kolkata');
// $date = date('Y-m-d h:i:s A');


// echo $date;
// $con = mysqli_connect('localhost', 'root', '', 'subscribers');
// $number = rand(100,999);

// $result = mysqli_query($con, "SELECT * FROM uniq WHERE number = '{$number}'");

// if(mysqli_num_rows($result) > 0){
//     echo "duplicate found";
//     $number = rand(100,999);
// }else{
//     $insert = mysqli_query($con, "INSERT INTO uniq (number) VALUES('{$number}')");
// }

// $all = mysqli_query($con, "SELECT * FROM uniq");
// echo "<ul>";
// while($row = mysqli_fetch_array($all)){
//     echo "<li>".$row['number']."</li>";
// }
// echo "</ul>";

// echo "<br>";
// echo "<h1>".$_SERVER['HTTP_HOST']."</h1>";
// echo "<h1>".$_SERVER['SERVER_NAME']."</h1>";
// echo "<h1>".$_SERVER['REQUEST_URI']."</h1>";


// testing date difference
// echo "<h1>Date difference</h1>";

// $start = strtotime("today");
// $end = strtotime("2020-05-06");

// $diff = abs($start - $end);

// $years = floor($diff / (365*60*60*24));

// $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));  
// echo $start ."<br>";
// echo $end;
// echo "<h2>".$months." Months</h1>";

require_once('db.php');
if(!$db::verifyEmail('ktmsulaim@gmail.com')){
    echo 'duplicate found';
}

// $db::verifyEmail('ktmsulaim@gmail.com');


?>