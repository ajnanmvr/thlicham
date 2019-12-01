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

// require_once('db.php');
// if(!$db::verifyEmail('ktmsulaim@gmail.com')){
//     echo 'duplicate found';
// }

// $db::verifyEmail('ktmsulaim@gmail.com');

// date_default_timezone_set('Asia/Kolkata');

// $date = date_create(date('Y-m-d', strtotime('now')));
// date_add($date, date_interval_create_from_date_string('1 year'));
// echo date_format($date, 'Y-m-d');


// require_once('db.php');
// require_once('manage/classes/subscription.php');
// if(Subscription::addSubscription(12, 1, 'year')){
//     echo "subscription added";
// }else{
//     echo "failed";
// }

        // date_default_timezone_set('Asia/Kolkata');
        // $now = date('Y-m-d', strtotime('now'));


        // $date = new DateTime($now);

        // $newDate = date_format($date, 'Y-m-d');

        // // $diff =  "1 year";

        // $expiry_date = date_add($date, date_interval_create_from_date_string("5 month"));
        
        // $exp_date = date_format($expiry_date, 'Y-m-d');

        // $newDate1 = new DateTime($newDate);
        // $newExp = new DateTime($exp_date);
        // $interval = $newDate1->diff($newExp);
        // $days = $interval->days;
        // $months = floor($days / 30);

        // echo $newDate;
        // echo '<br>';
        // echo $exp_date;
        // echo '<br>';
        // echo $months;

        // date_default_timezone_set('Asia/Kolkata');
        // $now = date('Y-m-d h:i:s');

        require_once('db.php');

        // $subscribers = $db->query("SELECT * FROM subscribers");

        // foreach($subscribers as $subscriber){
        //        echo $subscriber['id'];
        // }
        $total = $db->query("SELECT COUNT(*) as total FROM subscribers");
        foreach($total as $count){
                echo $count['total'];
        }

    
?>
      
      


