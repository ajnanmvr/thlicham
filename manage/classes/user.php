<?php

class User{
    public $id;
    public $first_name;
    public $last_name;
    public $username;
    public $password;
    public $email;
    public $created_at;
    public $updated_at;


    public static function query($sql){
        global $db;

        $results = $db->query($sql);
        $objArray = array();

        while($row = mysqli_fetch_array($results)){
            $objArray[] = self::instance($row);
        }

        return $objArray;

    }


    public static function allUsers(){
        global $db;

        return self::query("SELECT * FROM users");
    
    }

    public static function findById($id){
        global $db;

        $user = self::query("SELECT * FROM users WHERE id=".$id." LIMIT 1");

        return !empty($user) ? array_shift($user) : false;
    }

    public static function instance($row){
        $obj = new self;

        foreach($row as $rowColumn => $value){
            if($obj->hasColumn($rowColumn)){
                $obj->rowColumn = $value;
            }
        }

        return $obj;
    }

    private function hasColumn($rowColumn){
        $object = get_object_vars($this);
       return array_key_exists($rowColumn, $object);
    }

}


?>