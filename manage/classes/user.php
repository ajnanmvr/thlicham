<?php
    

class User{
    
        public $id;
        public $username;
        public $password;
        public $email;
        public $first_name;
        public $last_name;
        public $created_at;
        public $updated_at;
    
    
        public static function query($sql){
            global $db;
            
            $results = $db->query($sql);
            $objectArray = array();
            
            while($row = mysqli_fetch_array($results)){
                $objectArray[] = self::instance($row);
            }
            return $objectArray;
        }
    
    
        public static function all_users(){
            
            global $db;
            
            return self::query("SELECT * FROM users");
        }
    
        public static function findUserById($id){
            global $db;
            
            $user = self::query("SELECT * FROM users WHERE id=".$id." LIMIT 1");
            return !empty($user) ? array_shift($user) : false;
        }
    
    
        public static function verifyUser($username, $password){
            global $db;
            
            $username = $db->escapeString($username);
            $password = $db->escapeString($password);
            
            $sql = "SELECT * FROM users WHERE username = '{$username}' AND password = '{$password}' LIMIT 1";
            
            $user = self::query($sql);
            
            return !empty($user) ? array_shift($user) : false;
        }    
    
    
        public static function instance($user){
            $obj = new self;
            
//                $obj->id = $user['id'];
//                $obj->username = $user['username'];
//                $obj->password = $user['password'];
//                $obj->firstName = $user['first_name'];
//                $obj->lastName = $user['last_name'];
            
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
    

}
    
?>