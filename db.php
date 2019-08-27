<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'subscribers');

class Database{

    public static $connection;

    function __construct()
    {
        self::connect();
    }



    public static function connect(){
       self::$connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

       if(self::$connection){
        // echo "success";
        }else{
            die("connection failed. ". self::$connection->connect_error());
        }
    }

    public static function query($sql){
       $results = self::$connection->query($sql);
       return $results;
    }

    public static function findById($id){
        $sql = "SELECT * FROM subscribers WHERE id = {$id}";
        return self::query($sql);
    }

    public static function verifyEmail($email){
        $sql = "SELECT * FROM subscribers WHERE email = '{$email}'";
        $results = self::query($sql);
        
        if($results->num_rows > 1){
            return false;
        }else{
            return true;
        }
    }

    public static function verifyPhone($phone){
        $sql = "SELECT * FROM subscribers WHERE phone = '{$phone}'";
        $results = self::query($sql);

        if($results->num_rows > 1){
            return false;
        }else{
            return true;
        }
    }

    public static function addSubscriber($name, $so, $house, $place, $email, $phone, $district, $post, $pincode, $period, $type, $duration, $total, $promo){
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d h:i:s');

        $sql = "INSERT INTO subscribers(`name`, `so`, `house`, `place`, `email`, `phone`, `district`, `post`, `pincode`, `period`, `type`, `duration`, `total`, `promo`,`created_at`) ";
        $sql .= "VALUES('{$name}', '{$so}', '{$house}', '{$place}', '{$email}', '{$phone}', '{$district}', '{$post}', '{$pincode}', '{$period}', '{$type}', '{$duration}', '{$total}', '{$promo}', '{$date}')";

        $results = self::query($sql);

        if($results){
                session_start();

                $pfee=($total * 2) / 100;

                $_SESSION['name'] = $name;
                $_SESSION['so'] = $so;
                $_SESSION['house'] = $house;
                $_SESSION['place'] = $place;
                $_SESSION['email'] = $email;
                $_SESSION['phone'] = $phone;
                $_SESSION['district'] = $district;
                $_SESSION['post'] = $post;
                $_SESSION['pincode'] = $pincode;
                $_SESSION['type'] = $type;
                $_SESSION['duration'] = $duration;
                $_SESSION['period'] = $period;
                $_SESSION['total'] = $total;
                $_SESSION['pfee']  = $pfee;
                $_SESSION['grand_total'] = ($total + $pfee);
                $_SESSION['promo'] = $promo;

                $insert_id = mysqli_insert_id(self::$connection);


            self::redirect("thankyou.php?added&id=".$insert_id);
        }else{
            die('Failed '.self::$connection->error);
            session_unset();
        }
    }

    public function escapeString($string){
        $escaped = self::$connection->real_escape_string($string);
        return $escaped;
    }

    public static function redirect($url){
        header("Location: {$url}");
    }



}

$db = new Database();
?>