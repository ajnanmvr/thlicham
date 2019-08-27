<?php

class Pincode {
    public $id;
    public $office_name;
    public $pincode;
    public $district;
    public $rms;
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

    public static function allPincodes(){
        global $db;
        return self::query("SELECT * FROM pincodes");
        
    }

    public static function findById($id){
        global $db;
        return self::query("SELECT * FROM pincodes WHERE id={$id}");
    }

    public static function instance($row){
        $obj = new self;

        foreach($row as $rowColumn => $rowVal){
            if($obj->hasColumn($rowColumn)){
                $obj->$rowColumn = $rowVal;
            }
        }

        return $obj;
    }

    private function hasColumn($rowColumn){
        $object = get_object_vars($this);
        return array_key_exists($rowColumn, $object);
    }


    public function create(){
        global $db;

        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d h:i:s');

        $office_name = $db->escapeString($this->office_name);
        $pincode = $db->escapeString($this->pincode);
        $district = $db->escapeString($this->district);
        $rms = $db->escapeString($this->rms);

        $sql = "INSERT INTO pincodes (office_name, pincode, district, rms, created_at)";
        $sql .= " VALUES ('{$office_name}', '{$pincode}', '{$district}', '{$rms}', '{$date}')";

        if($db->query($sql)){
            $this->id == $db->inserted_id();
            return true;
        }else{
            return false;
        }
    }

    public function update(){
        global $db;

        date_default_timezone_set('Asia/Kolkata');
        $date = date('Y-m-d h:i:s');

        $id = $this->id;
        $office_name = $db->escapeString($this->office_name);
        $pincode = $db->escapeString($this->pincode);
        $district = $db->escapeString($this->district);
        $rms = $db->escapeString($this->rms);

        $sql = "UPDATE `pincodes` SET `office_name`='{$office_name}',`pincode`='{$pincode}',`district`='{$district}',`rms`='{$rms}',`updated_at`='{$date}' WHERE id={$id}";

        $db->query($sql);

        if(mysqli_affected_rows($db->connection)){
            return true;
        }else{
            return false;
        }
    }


    
} // end of class Pincode



?>