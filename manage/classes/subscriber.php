<?php

class Subscriber{

    public $id;
    public $name;
    public $so;
    public $house;
    public $place;
    public $email;
    public $phone;
    public $rms;
    public $district;
    public $post;
    public $pincode;
    public $type;
    public $duration;
    public $period;
    public $total;
    public $created_at;
    public $payment;
    public $promo;

    public $subscriber_id;

    public static function query($sql){
        global $db;

        $results = $db->query($sql);
        $objectArray = array();

        while($row = mysqli_fetch_array($results)){
            $objectArray[] = self::instance($row);
        }

        return $objectArray;
    }


    public static function allSubscribers(){
        global $db;
        return self::query("SELECT * FROM subscribers");
    }

    public static function allPrtSubscribers(){
        global $db;
        return self::query("SELECT * FROM subscribers WHERE type = 'print'");
    }

    public static function allDgtSubscribers(){
        global $db;
        return self::query("SELECT * FROM subscribers WHERE type = 'digital'");
    }

    public static function activePrntSubs(){
        global $db;
        return self::query("SELECT * FROM subscribers s INNER JOIN subscription sb ON s.id = sb.subscriber_id WHERE sb.status = 'active' AND s.type='print'");
    }

    public static function activeDgtSubs(){
        global $db;
        return self::query("SELECT * FROM subscribers s INNER JOIN subscription sb ON s.id = sb.subscriber_id WHERE sb.status = 'active' AND s.type='digital'");
    }


    public static function findById($id){
        global $db;
        return self::query("SELECT * FROM subscribers WHERE id=". $id);
    }

    public static function instance($user){
        $obj = new self;
        
        foreach($user as $userColumn => $value){
            if($obj->hasColumn($userColumn)){
                $obj->$userColumn = $value;
            }
        }
        
        return $obj;
    }


    private function hasColumn($userColumn){
        $object = get_object_vars($this);
        
        return array_key_exists($userColumn, $object);
    }

    public static function verifyEmail($email){
        global $db;

        $sql = "SELECT * FROM subscribers WHERE email = '{$email}'";
        $results = $db->query($sql);
        
        if($results->num_rows > 1){
            return false;
        }else{
            return true;
        }
    }

    public static function verifyPhone($phone){
        global $db;

        $sql = "SELECT * FROM subscribers WHERE phone = '{$phone}'";
        $results = $db->query($sql);

        if($results->num_rows > 1){
            return false;
        }else{
            return true;
        }
    }

    //create 
    public function create(){
        global $db;
        
        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d h:i:s');


        $name = $db->escapeString($this->name);
        $so = $db->escapeString($this->so);
        $house = $db->escapeString($this->house);
        $place = $db->escapeString($this->place);
        $email = $db->escapeString($this->email);
        $phone = $db->escapeString($this->phone);
        $district = $db->escapeString($this->district);
        $rms = $db->escapeString($this->rms);
        $post = $db->escapeString($this->post);
        $pincode = $db->escapeString($this->pincode);
        $type = $db->escapeString($this->type);
        $duration = $db->escapeString($this->duration);
        $period = $db->escapeString($this->period);
        $total = $db->escapeString($this->total);
        $promo = $db->escapeString($this->promo);

        $sql = "INSERT INTO subscribers (name, so, house, place, email, phone, district, rms, post, pincode, type, duration, period, total, created_at, promo)";
        $sql .= " VALUES ('{$name}', '{$so}', '{$house}', '{$place}', '{$email}', '{$phone}', '{$district}', '{$rms}', '{$post}', '{$pincode}', '{$type}', '{$duration}', '{$period}', '{$total}', '{$date}', '{$promo}')";

        

        if($db->query($sql)){
            $this->id = $db->inserted_id();
            return true;
        }else{
            return false;
        }
    }


    //update
    public function update(){
        global $db;
        $id = $this->id;
        $name = $db->escapeString($this->name);
        $so = $db->escapeString($this->so);
        $house = $db->escapeString($this->house);
        $place = $db->escapeString($this->place);
        $email = $db->escapeString($this->email);
        $phone = $db->escapeString($this->phone);
        $district = $db->escapeString($this->district);
        $rms = $db->escapeString($this->rms);
        $post = $db->escapeString($this->post);
        $pincode = $db->escapeString($this->pincode);
        $type = $db->escapeString($this->type);
        $duration = $db->escapeString($this->duration);
        $period = $db->escapeString($this->period);
        $total = $db->escapeString($this->total);
        $payment = $db->escapeString($this->payment);
        $promo = $db->escapeString($this->promo);
        $created_at = $db->escapeString($this->created_at);

        $sql = "UPDATE subscribers SET `name` = '{$name}', so = '{$so}', house = '{$house}', place = '{$place}', ";
        $sql .= "email = '{$email}', phone = '{$phone}', rms='{$rms}', district = '{$district}', post = '{$post}', pincode = '{$pincode}', ";
        $sql .= "type = '{$type}', duration = '{$duration}', period = '{$period}', total = '{$total}', payment = '{$payment}', promo = '{$promo}', created_at = '{$created_at}' ";
        $sql .= "WHERE id = {$id}";

        $db->query($sql);

        return mysqli_affected_rows($db->connection) == 1 ? true : false; 
    }


    // institution management
    public static function addInstitution($name, $place, $phone, $email){
        global $db;
        $number = rand(100, 999);
        $result = $db->query("SELECT * FROM uniq WHERE number = '{$number}'");

        if($result->num_rows > 0){
            $number = rand(100, 999);
        }else{
            $db->query("INSERT INTO uniq (number) VALUES('{$number}')");
        }

        $promo = 'TH'.$number;

        return $db->query("INSERT INTO `institutions`(`name`, `place`, `phone`, `email`, `promo`) VALUES ('{$name}', '{$place}','{$phone}', '{$email}', '{$promo}')");
    }

    public static function updateRms($pincode, $id){
        global $db;

        $sql = "SELECT * FROM pincodes WHERE pincode = {$pincode}";

        $results = $db->query($sql);

        if($results->num_rows >= 1){
            while($row = mysqli_fetch_array($results)){
                $rms = $row['rms'];
            }

            
    
            $update = "UPDATE subscribers SET rms = '{$rms}' WHERE id = {$id}";
    
            $db->query($update);
    
            if(mysqli_affected_rows($db->connection) == 1){
                return true;
            }else{
                return false;
            }
        }else{

            $rms = "NULL";

            $update = "UPDATE subscribers SET rms = '{$rms}' WHERE id = {$id}";
    
            $db->query($update);
    
            if(mysqli_affected_rows($db->connection) == 1){
                return true;
            }else{
                return false;
            }
        }

    }


} // End of class subscriber

?>