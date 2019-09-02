<?php

class Subscription {
    public $subscriber_id;
    public $method_id;
    public $payment_date;
    public $subscription_date;
    public $expiry_date;
    public $credits;
    public $credits_left;
    public $status = "not active";

    function __construct()
    {
        self::checkSubscription();
    }

    //update payment info
    public static function makePayment($subId){
        global $db;

        if($db->query("UPDATE subscribers SET payment = 1 WHERE id = {$subId}")){
            return true;
        }else{
            return false;
        }
    }


    //add subscription
    public static function addSubscription($subId, $method_id, $period, $duration){
        global $db;

        date_default_timezone_set('Asia/Kolkata');
        $now = date('Y-m-d', strtotime('now'));

        $credits = 0;
        $status = 'not active';

        $date = new DateTime($now);

        $newDate = date_format($date, 'Y-m-d');

        $diff =  $period." ".$duration;

        $expiry_date = date_add($date, date_interval_create_from_date_string($diff));
        
        $exp_date = date_format($expiry_date, 'Y-m-d');

        $newDate1 = new DateTime($newDate);
        $newExp = new DateTime($exp_date);
        $interval = $newDate1->diff($newExp);
        $days = $interval->days;
        $months = floor($days / 30);

        $credits = $months;

        if($credits >= 1){
            $status = 'active';
        }
        

        $sql = "INSERT INTO subscription (subscriber_id, method_id, subscription_date, expiry_date, credits, credits_left,status) ";
        $sql .= "VALUES({$subId}, {$method_id}, '{$newDate}', '{$exp_date}', {$credits}, {$credits}, '{$status}')";

        if($db->query($sql)){
            self::makePayment($subId);
            return true;
        }else{
            return false;
        }

    }

    public static function updateSubscription($subId, $method_id, $period, $duration){
        global $db;

        date_default_timezone_set('Asia/Kolkata');
        $now = date('Y-m-d', strtotime('now'));

        $credits = 0;
        $status = 'not active';

        $date = new DateTime($now);

        $newDate = date_format($date, 'Y-m-d');

        $diff =  $period." ".$duration;

        $expiry_date = date_add($date, date_interval_create_from_date_string($diff));
        
        $exp_date = date_format($expiry_date, 'Y-m-d');

        $newDate1 = new DateTime($newDate);
        $newExp = new DateTime($exp_date);
        $interval = $newDate1->diff($newExp);
        $days = $interval->days;
        $months = floor($days / 30);

        $credits = $months;

        if($credits >= 1){
            $status = 'active';
        }

        $sql = "UPDATE subscription SET method_id = {$method_id}, expiry_date = '{$exp_date}', credits = {$credits}, credits_left = {$credits}, status = '{$status}' ";
        $sql .= "WHERE subscriber_id = {$subId}";

        $db->query($sql);

        return mysqli_affected_rows($db->connection) == 1 ? true : false;
    }

    public static function hasSubscription($subId){
        global $db;

        $results = $db->query("SELECT * FROM subscription WHERE subscriber_id = {$subId} LIMIT 1");

        if($results->num_rows == 1){
            return true;
        }else{
            return false;
        }
    }

    public static function removeSubscription($subid){
        global $db;

        $sql = "DELETE FROM subscription WHERE subscriber_id = {$subid}";

        if($db->query($sql)){
            return true;
        }else{
            return false;
        }
    }

    public static function getSubscription($subId){
        global $db;

        $sql = "SELECT * FROM subscription WHERE subscriber_id = {$subId}";

        $results = $db->query($sql);

        return $results;
    }

    public static function checkSubscriptionById($subId){
        global $db;

        $results = $db->query("SELECT * FROM subscription WHERE subscriber_id = {$subId}");

        if($results->num_rows == 1){
            while($row = mysqli_fetch_array($results)){
                $credits_left = $row['credits_left'];
            }

            if($credits_left >= 1){
                $db->query("UPDATE subscription SET status = 'active' WHERE subscriber_id = {$subId}");

                if(mysqli_affected_rows($db->connection) == 1){
                    return true;
                }else{
                    return false;
                }
            }else{
                $db->query("UPDATE subscription SET status = 'not active' WHERE subscriber_id = {$subId}");

                if(mysqli_affected_rows($db->connection) == 1){
                    return true;
                }else{
                    return false;
                }
            }
        }
    }

    private static function checkSubscription(){
        global $db;
        $subscribers = $db->query("SELECT * FROM subscribers");

        foreach($subscribers as $subscriber){
            $subId = $subscriber['id'];

            self::checkSubscriptionById($subId);
        }
    }

    // all payment methods
    public static function paymentMethods(){
        global $db;

        $sql = "SELECT * FROM payment_methods";
        $results = $db->query($sql);
        return $results;
    }

    public static function getMethod($subId){
        global $db;

        $results = $db->query("SELECT m.name FROM payment_methods m INNER JOIN subscription s ON s.method_id = m.id WHERE s.subscriber_id = {$subId}");

        return $results;
    }

    public static function totalAmount(){
        global $db;

        $sql = "SELECT SUM(sb.total) as total FROM subscribers sb INNER JOIN subscription sc ON sb.id = sc.subscriber_id WHERE sc.status = 'active'";

        $result = $db->query($sql);
        return $result;
    }

    // dispatching 
    public static function dispatch($subId){
        global $db;
        
        $sql = "SELECT credits_left FROM subscription WHERE subscriber_id = {$subId}";

        $result = $db->query($sql);
        
        if($result){
            if($result->num_rows >= 1){

                while($row = mysqli_fetch_array($result)){
                    $credits_left = $row['credits_left'];
                }
                
                $credits_left--;
        
                //udpate into the database
                self::updateCredits($subId, $credits_left);
            }else{
                return false;
            }
        }else{
            return false;
        }
        
       

    }

    public static function updateCredits($subId, $credits){
        global $db;

        $db->query("UPDATE subscription SET credits_left = {$credits} WHERE subscriber_id = {$subId}");

        return mysqli_affected_rows($db->connection) == 1 ? true : false;

    }

    public static function dispatchLog($subId, $issueId, $type){
        global $db;

        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d h:i:s');


        $sql = "INSERT INTO dispatch_history(subscriber_id, issue_id, type, date) ";
        $sql .= "VALUES({$subId}, {$issueId}, '{$type}', '{$date}')";

        if($db->query($sql)){
            return true;
        }else{
            return false;
        }
    }

    public static function getDispatchLog(){
        global $db;

        $sql = "SELECT * FROM dispatch_history WHERE type = 'personal'";
        return $db->query($sql);
    }


} // End of class Subscription

$subscription = new Subscription();

?>